<?php

if ($_SERVER['REQUEST_METHOD'] === "OPTIONS") return false;

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");