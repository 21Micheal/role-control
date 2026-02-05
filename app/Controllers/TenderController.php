<?php

class TenderController extends Controller
{
    public function approve($id)
    {
        TenderRepository::approve((int) $id);
        redirect('/tenders');
    }


}
