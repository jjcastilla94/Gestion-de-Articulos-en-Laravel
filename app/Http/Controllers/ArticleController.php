<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use App\Models\Article;

    class ArticleController extends Controller{

        public function index(){
            // Si está autenticado, mostrar solo los artículos del usuario
            // Si no está autenticado, mostrar todos los artículos
            if (auth()->check()) {
                $artic = Article::with('user')
                    ->where('user_id', auth()->id())
                    ->orderBy('date', 'desc')
                    ->get();
            } else {
                $artic = Article::with('user')->orderBy('date', 'desc')->get();
            }
            return view('articles.index', compact('artic'));
        }

        public function show($id){
            $artic = Article::with('user')->findOrFail($id);
            return view('articles.show', compact('artic'));
        }

        public function create(){
            return view('articles.create');
        }

        public function store(Request $request) {
            $request->validate([
                'title' => 'required|min:3',
                'body'  => 'required|min:10',
                'date'  => 'required|date',
            ]);

            $article = new Article();
            $article->title = $request->title;
            $article->body  = $request->body;
            $article->date  = $request->date;
            $article->user_id = auth()->id();
            $article->save();

            return redirect()->route('articles.index')->with('success', 'Artículo creado.');
        }

        // Formulario de editar
        public function edit($id){
            $article = Article::findOrFail($id);

            // Impedir editar artículos de otro usuario
            if ($article->user_id != auth()->id()) {
                return redirect()->route('articles.index')->with('error', 'No tienes permiso para editar este artículo.');
            }

            return view('articles.create', compact('article')); 
        }

        public function update(Request $request, $id){
            $article = Article::findOrFail($id);

            if ($article->user_id != auth()->id()) {
                abort(403);
            }

            $request->validate([
                'title' => 'required',
                'body' => 'required',
                'date' => 'required|date',
            ]);

            $article->update($request->only('title', 'body', 'date'));

            $article->save();

            return redirect()->route('articles.index')->with('success', 'Artículo actualizado');
        }


        public function destroy($id) 
        {
            $article = Article::find($id);

            if (!$article) {
                return redirect()->route('articles.index')->with('error', 'Artículo no encontrado.');
            }

            try {
                $article->delete();
                return redirect()->route('articles.index')->with('success', 'Artículo eliminado.');
            } catch (\Exception $e) {
                return redirect()->route('articles.index')->with('error', 'Error al borrar el artículo.');
            }
        }
    }