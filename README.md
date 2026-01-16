# uazapiGO PHP SDK

PHP SDK for the uazapiGO WhatsApp API.

## Installation

Install the SDK using [Composer](https://getcomposer.org/):

```bash
composer require uaizap/sdk
```

## Usage

### Instantiation

To create a new client, you need to provide your API token:

```php
require_once 'vendor/autoload.php';

$client = new Uaizap\Sdk\UaizapClient('YOUR_INSTANCE_TOKEN');
```

To use the administrative endpoints, you need to create a client with your admin token:

```php
$adminClient = Uaizap\Sdk\UaizapClient::createWithAdminToken('YOUR_ADMIN_TOKEN');
```

### Instances

**Create an instance**

```php
$instance = $adminClient->initInstance('my-new-instance');
$client->setToken($instance['token']);
```

**List all instances**

```php
$instances = $adminClient->listAllInstances();
```

**Connect an instance**

```php
$client->connectInstance();
```

**Get instance status**

```php
$status = $client->status();
```

**Delete an instance**

```php
$adminClient->delete('INSTANCE_ID');
```

**Logout an instance**

```php
$client->logout();
```

### Sending Messages

**Send a text message**

```php
$client->sendText('5511999999999', 'Hello, world!');
```

**Send an image**

```php
$client->sendImage('5511999999999', '/path/to/your/image.jpg');
```

**Send a video**

```php
$client->sendVideo('5511999999999', '/path/to/your/video.mp4');
```

**Send an audio**

```php
$client->sendAudio('5511999999999', '/path/to/your/audio.mp3');
```

**Send a document**

```php
$client->sendDocument('5511999999999', '/path/to/your/document.pdf');
```

## Testing

To run the tests, you will need to have [PHPUnit](https://phpunit.de/) installed. You can install it using Composer:

```bash
composer require --dev phpunit/phpunit
```

Then, to run the tests, execute the following command:

```bash
./vendor/bin/phpunit
```
