<?php

test('the home dashboard is rendered at the root and home URLs', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('Admin Dashboard');

    $this->get('/home')
        ->assertOk()
        ->assertSeeText('Admin Dashboard');
});
