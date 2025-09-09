<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Category;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::with('category')->get();
        return view('admin.index', compact('contacts'));
    }

    public function create(Request $request)
    {
        $categories = Category::all();
        $data = $request->all();
        return view('inquiries.create', compact('categories', 'data'));
    }

    public function confirm(Request $request)
    {
        $request->merge([
            'tel' => $request->tel1 . $request->tel2 . $request->tel3,
        ]);

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => ['required', Rule::in(['1', '2', '3'])],
            'email' => 'required|email',
            'tel' => 'required|digits_between:10,11',
            'address' => 'required',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|max:120',
        ], [
            'first_name.required' => '姓を入力してください',
            'last_name.required' => '名を入力してください',
            'gender.required' => '性別を選択してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレスはメール形式で入力してください',
            'tel.required' => '電話番号を入力してください',
            'address.required' => '住所を入力してください',
            'category_id.required' => 'お問い合わせの種類を選択してください',
            'content.required' => 'お問い合わせ内容を入力してください',
            'content.max' => 'お問い合わせ内容は120文字以内で入力してください',
        ]);

        $contact = $request->only(['first_name', 'last_name', 'gender', 'email', 'tel', 'address', 'building', 'category_id', 'content']);
        $categories = Category::all();
        $data = $request->all();
        return view('inquiries.confirm', compact('contact', 'data', 'categories'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'tel' => $request->tel1 . '-' . $request->tel2 . '-' . $request->tel3,
            'detail' => $request->content,
            'gender' => match ($request->gender) {
                '男性' => 1,
                '女性' => 2,
                'その他' => 3,
                default => 1,
            },
        ]);

        Contact::create($request->only([
            'category_id',
            'first_name',
            'last_name',
            'gender',
            'email',
            'tel',
            'address',
            'building',
            'detail',
        ]));

        return view('inquiries.thanks');
    }
}