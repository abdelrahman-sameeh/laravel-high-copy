<?php

use Core\Contracts\PipelineInterface;
use Core\Pipeline\Pipeline;


return [
  PipelineInterface::class => Pipeline::class,
  // القيم الأساسية تُربط باسم parameter في constructor؛ إعدادات التطبيق توضع هنا.
  'host' => 'localhost',
  'database' => 'booking',
];
