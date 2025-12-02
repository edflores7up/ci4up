<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contacts extends BaseController
{
    protected $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
        helper(['form', 'url']);
    }

    // READ - list all contacts
    public function index()
    {
        $data['contacts'] = $this->contactModel->findAll();

        return view('contacts/index', $data);
    }

    // CREATE - show form
    public function create()
    {
        return view('contacts/create');
    }

    // CREATE - handle form submit
    public function store()
    {
        $this->contactModel->save([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/contacts');
    }

    // UPDATE - show edit form
    public function edit($id = null)
    {
        $contact = $this->contactModel->find($id);

        if (!$contact) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Contact not found");
        }

        return view('contacts/edit', ['contact' => $contact]);
    }

    // UPDATE - handle edit submit
    public function update($id = null)
    {
        $this->contactModel->update($id, [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/contacts');
    }

    // DELETE
    public function delete($id = null)
    {
        $this->contactModel->delete($id);

        return redirect()->to('/contacts');
    }
}
