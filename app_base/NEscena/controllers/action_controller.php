<?php

/**
 * Controller por defecto si no se usa el routes
 *
 */
class ActionController extends AppController
{

    public function index()
    {
        View::template("inner-page");
    }
}
