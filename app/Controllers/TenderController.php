<?php

class TenderController extends Controller
{
    public function approve($id)
    {
        $tender = TenderRepository::find((int) $id);

        if (!$tender) {
            abort(404);
        }

        $this->authorize('approve', $tender);

        TenderRepository::approve($tender['id']);

        redirect('/tenders');
    }
}
