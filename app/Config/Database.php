<?php

namespace App\Config;

class Database 
{
    // default connection
    public const DB_HOST = 'localhost';
    public const DB_USERNAME = 'jonathan';
    public const DB_PASSWORD = '123';
    public const DB_DATABASE = 'ipapi';
    public const DB_DRIVER = 'mysql';
    public const DB_NUMBER = '';

    // second connection
    public const DB_SECOND_HOST = 'localhost';
    public const DB_SECOND_USERNAME = '';
    public const DB_SECOND_PASSWORD = '';
    public const DB_SECOND_DATABASE = 'database2';
    public const DB_SECOND_DRIVER = 'mysql';
    public const DB_SECOND_NUMBER = '2';    
}