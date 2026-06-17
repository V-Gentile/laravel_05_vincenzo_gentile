<x-layout>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="mb-4">Scrivici un messaggio</h2>
            
            <form action="{{ route('contact.submit') }}" method="POST" class="shadow p-4 bg-white rounded">
                @csrf 
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nome Completo</label>
                    <input type="text" name="name" class="form-control" id="name" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Indirizzo Email</label>
                    <input type="email" name="email" class="form-control" id="email" required>
                </div>
                
                <div class="mb-3">
                    <label for="message" class="form-label">Il tuo messaggio</label>
                    <textarea name="message" class="form-control" id="message" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-dark w-100">Invia Messaggio</button>
            </form>
        </div>
    </div>
</x-layout>
