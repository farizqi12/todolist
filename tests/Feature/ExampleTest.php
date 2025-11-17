<?php

test('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('route ini bekerja', function(){
    $response =$this->get('/login');

    $response->assertStatus(200);
});

