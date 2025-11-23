<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // 入力フォーム
    public function create(Request $request)
    {
        if ($request->has('home')) {
        session()->forget('contact_input');
        }

        $contact = session('contact_input', []);
        $categories = Category::all();
        return view('contact.create' , compact('contact', 'categories'));
    }


    // 確認画面
    public function confirm(ContactRequest $request)
    {
        $contact = $request -> all();
        session(['contact_input' => $contact]);
        $categories = Category::all();
        return view('contact.confirm' , compact('contact'));
    }


    // 送信完了
    public function thanks(Request $request)
    {     
        $contactData = session('contact_input');
        
        $tel = ($contactData['tel1'] ?? '') . ($contactData['tel2'] ?? '') . ($contactData['tel3'] ?? '');

        Contact::create([
            'first_name'  => $contactData['first_name'],
            'last_name'   => $contactData['last_name'],
            'gender'      => $contactData['gender'],
            'email'       => $contactData['email'],
            'tel'         => $tel,
            'address'     => $contactData['address'],
            'building'    => $contactData['building'] ?? null,
            'category_id' => $contactData['category_id'],
            'detail'     => $contactData['detail'],
        ]);

            session()->forget('contact_input');

            return view('contact.thanks');
    }

  
    // 管理画面
    public function admin(Request $request)
    {
        $query = Contact::query()->with('category');

        if ($request->keyword) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"])
                  ->orWhereRaw("CONCAT(last_name, ' ', first_name) like ?", ["%{$keyword}%"])
                  ->orWhereRaw("CONCAT(first_name, last_name) = ?", [$keyword])
                  ->orWhereRaw("CONCAT(last_name, first_name) = ?", [$keyword])
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->date) {
         $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->paginate(7)->appends($request->all());
        $categories = Category::all();

        return view('contact.admin', compact('contacts', 'categories'));
    }


    // 検索
    public function search(Request $request)
    {
        return redirect()->route('admin', $request->all());
    }


    // 検索リセット
    public function reset()
    {
        return redirect()->route('admin');
    }


    //モーダル削除
    public function destroy(Request $request)
    {
        $id = $request->input('id');
    
        Contact::findOrFail($id)->delete();

        return redirect()->back();
    }


    // エクスポート
    public function export(Request $request)
    {
        $query = Contact::query()->with('category');

        if ($request->keyword) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('first_name', 'like', "%{$keyword}%")
                  ->orWhere('last_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $contacts = $query->get();

        // CSV生成
        $csvData = "名前,性別,メールアドレス,お問い合わせ種類,内容\n";

        foreach ($contacts as $contact) {
            $genderText = $contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他');
            $category = $contact->category->content ?? '';
            $csvData .= "{$contact->first_name} {$contact->last_name},{$genderText},{$contact->email},{$category},{$contact->detail}\n";
        }

        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="contacts.csv"');
    }


}
