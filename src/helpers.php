<?php

function dd(mixed ...$data): never
{
    var_dump($data);
    die();
}
