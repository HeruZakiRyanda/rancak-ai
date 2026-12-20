<?php

test('the application returns a successful response', function () {
    buatTabelBudaya();

    try {
        $response = $this->get('/');

        $response->assertStatus(200);
    } finally {
        hapusTabelBudaya();
    }
});
