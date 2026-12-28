<?php

function e(string $texto){
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}