<?php

namespace App\Controllers;

use App\Models\ReviewModel;

class ReviewController extends BaseController
{
    public function index()
    {
        return view('review');
    }

    public function saveReview()
    {
        $model = new ReviewModel();

        $data = [
            'mobile' => $this->request->getPost('mobile'),
            'rating' => $this->request->getPost('rating'),
            'comment' => $this->request->getPost('comment')
        ];

        $model->insert($data);

        return redirect()->to('/');
    }
}