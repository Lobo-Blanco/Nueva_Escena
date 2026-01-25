<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class PortfolioController extends AppController
{

    public function index()
    {
        View::template("details-page");
    }
}
