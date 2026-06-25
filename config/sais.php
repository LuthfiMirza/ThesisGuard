<?php

return [
    'repository_path' => env('SAIS_REPOSITORY_PATH', storage_path('app/academic-repository')),
    'dataset_repository_path' => env('SAIS_DATASET_REPOSITORY_PATH', storage_path('app/repository')),
    'crossref_mailto' => env('CROSSREF_MAILTO', env('MAIL_FROM_ADDRESS', 'researcher@example.com')),
];
