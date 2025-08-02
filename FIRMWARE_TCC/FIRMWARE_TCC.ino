#include "secrets.h"               // Inclui o arquivo com as credenciais e certificados
#include <WiFiClientSecure.h>      // Biblioteca para comunicação segura via Wi-Fi
#include <PubSubClient.h>          // Biblioteca para MQTT
#include <ArduinoJson.h>           // Biblioteca para manipulação de JSON
#include "WiFi.h"                  // Biblioteca para funções de Wi-Fi
#include <Adafruit_AHTX0.h>        // Biblioteca para o sensor de umidade e temperatura
#include <time.h>                  // Biblioteca para manipulação de tempo

#define LED_PIN 2                  // Define o pino do LED para simular a válvula de irrigação

Adafruit_AHTX0 aht;                // Instancia o sensor de umidade e temperatura
WiFiClientSecure net = WiFiClientSecure();  // Instancia o cliente seguro para conexão com AWS
PubSubClient client(net);          // Instancia o cliente MQTT

#define AWS_IOT_PUBLISH_TOPIC   "esp32/pub"  // Tópico para publicar mensagens
#define AWS_IOT_SUBSCRIBE_TOPIC "esp32/sub"  // Tópico para se inscrever e receber mensagens

float h;                           // Variável para armazenar umidade
float t;                           // Variável para armazenar temperatura
unsigned long ledOffTime = 0;      // Armazena o tempo em que o LED deve ser desligado
bool ledOn = false;                // Flag para indicar se o LED está ligado

// Função para configurar o NTP
void initTime() {
  configTime(0, 0, "pool.ntp.org", "time.nist.gov");  // Configura o ESP32 para usar servidores NTP
  delay(1000);  // Aguarda a sincronização inicial
}

// Função para conectar ao AWS IoT
void connectAWS() {
  WiFi.mode(WIFI_STA);             // Configura o Wi-Fi para modo estação
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);  // Conecta-se à rede Wi-Fi

  Serial.println("Connecting to Wi-Fi");
  while (WiFi.status() != WL_CONNECTED) {
    Serial.print(WiFi.status());   // Exibe o status da conexão
    delay(500);                    // Aguarda meio segundo
    Serial.print(".");
  }

  // Configura certificados para conexão segura com AWS IoT
  net.setCACert(AWS_CERT_CA);
  net.setCertificate(AWS_CERT_CRT);
  net.setPrivateKey(AWS_CERT_PRIVATE);

  client.setServer(AWS_IOT_ENDPOINT, 8883);  // Define o servidor MQTT e porta
  client.setCallback(messageHandler);        // Define a função de callback para mensagens recebidas

  Serial.println("Connecting to AWS IoT");
  while (!client.connect(THINGNAME)) {
    Serial.print(".");                   // Exibe um ponto enquanto tenta conectar
    delay(1000);                         // Aguarda um segundo entre tentativas
  }

  if (!client.connected()) {
    Serial.println("AWS IoT Timeout!");  // Exibe mensagem de timeout
    return;
  }

  client.subscribe(AWS_IOT_SUBSCRIBE_TOPIC);  // Inscreve-se no tópico para receber mensagens
  Serial.println("AWS IoT Connected!");      // Mensagem indicando que a conexão foi bem-sucedida
}

// Função para publicar uma mensagem no AWS IoT
void publishMessage() {
  StaticJsonDocument<200> doc;  // Cria um documento JSON com capacidade para 200 bytes

  // Converte valores de umidade e temperatura para string com 2 casas decimais
  char humidityStr[8];
  char temperatureStr[8];
  dtostrf(h, 6, 2, humidityStr);
  dtostrf(t, 6, 2, temperatureStr);

  doc["deviceId"] = THINGNAME;      // Adiciona o ID do dispositivo ao JSON
  doc["humidity"] = humidityStr;    // Adiciona a umidade ao JSON
  doc["temperature"] = temperatureStr;  // Adiciona a temperatura ao JSON

  // Captura o timestamp atual como número de segundos desde a Epoch (1970-01-01T00:00:00Z)
  time_t now;
  struct tm timeinfo;
  if (getLocalTime(&timeinfo)) {
    time(&now);                     // Obtém o timestamp atual
    doc["timestamp"] = now;        // Adiciona o timestamp como número (epoch time)

    // Ajusta o timestamp para o horário de Brasília (UTC-3)
    timeinfo.tm_hour -= 3;
    mktime(&timeinfo);  // Recalcula o timestamp após o ajuste

    // Adiciona o timestamp no formato ISO 8601 ajustado
    char iso8601Buff[25];
    strftime(iso8601Buff, sizeof(iso8601Buff), "%Y-%m-%dT%H:%M:%SZ", &timeinfo);
    doc["timestamp_iso8601"] = iso8601Buff;  // Adiciona o timestamp como string
  } else {
    Serial.println("Failed to obtain current time");  // Mensagem de falha ao obter o tempo
    doc["timestamp"] = 0;  // Valor padrão em caso de falha
    doc["timestamp_iso8601"] = "0000-00-00T00:00:00Z";  // Valor padrão em caso de falha
  }

  char jsonBuffer[512];
  serializeJson(doc, jsonBuffer);  // Serializa o documento JSON para o buffer

  client.publish(AWS_IOT_PUBLISH_TOPIC, jsonBuffer);  // Publica a mensagem no tópico MQTT
}

// Função de callback para mensagens recebidas
void messageHandler(char* topic, byte* payload, unsigned int length) {
  Serial.print("incoming: ");
  Serial.println(topic);  // Exibe o tópico da mensagem recebida

  StaticJsonDocument<200> doc;  // Cria um documento JSON para deserializar a mensagem
  deserializeJson(doc, payload, length);  // Deserializa o payload JSON
  const char* command = doc["command"];  // Obtém o comando do JSON
  int duration = doc["duration"]; // Obtém a duração em minutos do JSON
  Serial.println(command);  // Exibe o comando recebido

  if (strcmp(command, "on") == 0) {
    digitalWrite(LED_PIN, HIGH);  // Liga o LED se o comando for "on"
    ledOn = true;
    ledOffTime = millis() + (duration * 60000);  // Define o tempo para desligar o LED conforme a duração configurada
  } else if (strcmp(command, "off") == 0) {
    digitalWrite(LED_PIN, LOW);  // Desliga o LED se o comando for "off"
    ledOn = false;
  }
}

void setup() {
  Serial.begin(115200);  // Inicia a comunicação serial a 115200 bps
  pinMode(LED_PIN, OUTPUT);  // Define o pino do LED como saída
  digitalWrite(LED_PIN, LOW);  // Garante que o LED esteja apagado

  if (!aht.begin()) {
    Serial.println("Could not find AHT? Check wiring");  // Mensagem de erro se o sensor não for encontrado
    while (1) delay(10);  // Loop infinito em caso de erro
  }

  initTime();  // Configura o NTP para obter a hora atual
  connectAWS();  // Conecta ao AWS IoT
}

void loop() {
  sensors_event_t humidity, temp;  // Estruturas para armazenar dados do sensor
  aht.getEvent(&humidity, &temp);  // Obtém os dados do sensor

  h = humidity.relative_humidity;  // Armazena a umidade
  t = temp.temperature;           // Armazena a temperatura

  if (isnan(h) || isnan(t)) {
    Serial.println(F("Failed to read from AHT sensor!"));  // Mensagem de erro se a leitura falhar
    return;
  }

  Serial.print(F("Umidade: "));
  Serial.print(h);  
  Serial.print(F("%  Temperatura: "));
  Serial.print(t);  
  Serial.println(F("°C "));  // Exibe os valores de umidade e temperatura

  // Verifica se é hora de desligar o LED
  if (ledOn && millis() > ledOffTime) {
    digitalWrite(LED_PIN, LOW);  // Desliga o LED
    ledOn = false;
  }

  publishMessage();  // Publica os dados no AWS IoT
  client.loop();     // Mantém a conexão MQTT
  delay(5000);       // Aguarda 10 segundos antes da próxima leitura
}
