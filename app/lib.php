<?php

use Aws\S3\S3Client;
use AzureOss\Storage\Blob\BlobServiceClient;
use AzureOss\Storage\BlobFlysystem\AzureBlobStorageAdapter;
use Google\Cloud\Storage\StorageClient;
use Lagdo\DbAdmin\App\DbAdminPackage;
use Lagdo\DbAdmin\App\DbAuditPackage;
use Lagdo\DbAdmin\App\Ui\AdminUiBuilder;
use Lagdo\DbAdmin\App\Ui\AuditUiBuilder;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\GoogleCloudStorage\GoogleCloudStorageAdapter;
use League\Flysystem\GoogleCloudStorage\UniformBucketLevelAccessVisibility;

use function Jaxon\attr;
use function Jaxon\jaxon;
use function Jaxon\storage;

if (!function_exists('env')) {
    function env(string $name, mixed $default = null): mixed
    {
        return $_ENV[$name] ?? $default;
    }
}

function page(): string
{
    return ($_GET['page'] ?? '') === 'audit' ? 'dbaudit' : 'dbadmin';
}

function ui_builder(): AuditUiBuilder|AdminUiBuilder
{
    $class = ($_GET['page'] ?? '') === 'audit' ?
        AuditUiBuilder::class : AdminUiBuilder::class;
    return jaxon()->di()->g($class);
}

function base_dir(): string
{
    return dirname(__DIR__);
}

function log_file(): string
{
    return base_dir() . '/logs/' . page();
}

function setup_file(): string
{
    return __DIR__ . '/config/jaxon.php';
}

function send_error(string $message): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo $message, "\n";
}

function setup_app(): void
{
    // Register the AWS S3 storage adapter.
    storage()->registerDriver('aws-s3', function(string $sRootDir, array $aOptions) {
        $client = new S3Client($aOptions['client'] ?? []);
        // $forwardedOptions = [
        //     ...AwsS3V3Adapter::AVAILABLE_OPTIONS,
        //     'ContentMD5',
        //     'ContentSHA256',
        // ];
        // return new AwsS3V3Adapter($client, $aOptions['bucket'] ?? '',
        //     $sRootDir, forwardedOptions: $forwardedOptions);
        return new AwsS3V3Adapter($client, $aOptions['bucket'] ?? '', $sRootDir);
    });
    // Register the Azure Blob storage adapter.
    storage()->registerDriver('azure-blob', function(string $sRootDir, array $aOptions) {
        $client = BlobServiceClient::fromConnectionString($aOptions['dsn']);
        $container = $client->getContainerClient($aOptions['container']);
        return new AzureBlobStorageAdapter($container, $sRootDir);
    });
    // Register the Google Cloud storage adapter.
    storage()->registerDriver('google-cloud', function(string $sRootDir, array $aOptions) {
        $client = new StorageClient($aOptions['client'] ?? []);
        $bucket = $client->bucket($aOptions['bucket'] ?? '');
        return new GoogleCloudStorageAdapter(bucket: $bucket, prefix: $sRootDir,
            visibilityHandler: new UniformBucketLevelAccessVisibility());
    });

    $configDir = __DIR__ . '/config/dbadmin';
    ($_GET['page'] ?? '') !== 'audit' ?
        DbAdminPackage::register($configDir, 'ajax.php') :
        DbAuditPackage::register($configDir, 'ajax.php?page=audit');
}

function jaxon_css(): string
{
    return jaxon()->css();
}

function jaxon_js(): string
{
    return jaxon()->js();
}

function jaxon_script(): string
{
    return jaxon()->script();
}

function jaxon_ready(): string
{
    $class = ($_GET['page'] ?? '') === 'audit' ?
        DbAuditPackage::class : DbAdminPackage::class;
    return attr()->package($class, 'ready');
}

function query_editor(): string
{
    $class = ($_GET['page'] ?? '') === 'audit' ?
        DbAuditPackage::class : DbAdminPackage::class;
    return jaxon()->di()->g($class)->editor();
}
