    <?php
    
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;

    class PostController extends Controller
    {

        public function create()
        {
            return view('posts.create');
        }


        public function store(Request $request)
        {

            return "Vārds: " . $request->name .
                "<br>Email: " . $request->email .
                "<br>Feedback: " . $request->feedback;

                Post::create([
            "title"=>$request->input('title'),
            'content'=>$request->input('content')
        ]);
        return "succses";
        }

    }

