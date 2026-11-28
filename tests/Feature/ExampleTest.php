<?php

test('homepage redirects to students list', function () {
    $response = $this->get('/');

    $response->assertRedirect('/students');
});
