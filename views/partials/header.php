<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'ClinicDesk', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= defined('BASE_URL') ? BASE_URL : '' ?>public/assets/adminlte/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/adminlte/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">