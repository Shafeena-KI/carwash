<?php

namespace App\Controllers;

use App\Models\ReviewModel;
use App\Models\AdminModel;

class AdminController extends BaseController
{
    public function login()
    {
        return view('admin/login');
    }

    public function checkLogin()
    {
        $email = $this->request->getPost('email');

        $password = $this->request->getPost('password');

        $model = new AdminModel();

        $admin = $model
            ->where('email', $email)
            ->where('status', 1)
            ->first();

        if ($admin && password_verify($password, $admin['password'])) {
            session()->set([
                'admin_id' => $admin['id'],
                'admin_name' => $admin['name'],
                'admin_email' => $admin['email'],
                'isLoggedIn' => true
            ]);

            return redirect()->to(site_url('admin/dashboard'));
        }

        return redirect()->back()->with('error', 'Invalid Login');
    }

    public function dashboard()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(site_url('admin'));
        }

        $reviewModel = new ReviewModel();

        $data['reviews'] = $reviewModel->findAll();

        return view('admin/dashboard', $data);
    }

    public function forgotPassword()
    {
        return view('admin/forgot_password');
    }

    public function sendOtp()
    {
        $mobile = $this->request->getPost('mobile');

        $model = new AdminModel();

        $admin = $model->where('mobile', $mobile)->first();

        if (!$admin) {
            return redirect()->back()->with('error', 'Mobile number not found');
        }

        $otp = rand(1000, 9999);

        $model->update($admin['id'], [
            'otp' => $otp
        ]);

        session()->set('reset_mobile', $mobile);

        // Temporary display OTP
        session()->setFlashdata('otp', $otp);

        return redirect()->to(site_url('change-password'));
    }

    public function changePassword()
    {
        return view('admin/change_password');
    }

    public function updatePassword()
    {
        $mobile = session()->get('reset_mobile');

        $otp = $this->request->getPost('otp');

        $password = $this->request->getPost('password');

        $model = new AdminModel();

        $admin = $model
            ->where('mobile', $mobile)
            ->where('otp', $otp)
            ->first();

        if ($admin) {
            $model->update($admin['id'], [
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'otp' => null
            ]);

            session()->remove('reset_mobile');

            return redirect()->to(site_url('admin'))
                ->with('success', 'Password updated successfully');
        }

        return redirect()->back()->with('error', 'Invalid OTP');
    }

    public function manageAdmins()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(site_url('admin'));
        }
        $model = new AdminModel();
        $data['admins'] = $model->findAll();
        return view('admin/manage_admins', $data);
    }

    public function saveAdmin()
    {
        $model = new AdminModel();

        $id = $this->request->getPost('id');

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'mobile' => $this->request->getPost('mobile'),
            'status' => $this->request->getPost('status')
        ];

        // Password update only if entered
        if (
            $this->request->getPost('password') &&
            $this->request->getPost('password') != '********'
        ) {

            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        if ($id) {

            $model->update($id, $data);

            $message = 'Admin updated successfully';

        } else {

            $model->insert($data);

            $message = 'Admin added successfully';
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }

    public function deleteAdmin()
    {
        $id = $this->request->getPost('id');

        $model = new AdminModel();

        $model->delete($id);

        return $this->response->setJSON([
            'status' => 'success'
        ]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('admin'));
    }
}