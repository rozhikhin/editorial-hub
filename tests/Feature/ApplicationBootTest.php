<?php

it('opens the welcome page', function () {
    $this->get('/')->assertStatus(200);

});
