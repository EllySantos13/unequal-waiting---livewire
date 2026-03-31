 <div class="container d-flex justify-content-center align-items-center">

        <section class="mb-6">
            <div class="card text-center ">
                <div class="card shadow-lg p-4" style="width: 450px; border: radius 20px;">
                    <div class="card-body">
                        <span class="center border">
                            <h2 class="mb-3 ps-2">
                                <i class="bi bi-heart-pulse"></i>
                                <h2 class="card-title fw-bold text-primary">UNEQUAL WAITING</h2>
                                <p class="text-body-secondary">Sistema de Acesso à Saúde Pública
                                </p>
                            </h2>
                        </span>

                        @if (session()->has('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form wire:submit.prevent='login'>
                        <div class="mb-3 text-start fw-bold">
                            <label for="formGroupExampleInput" class="form-label">Email</label>
                            <input type="text" wire:model='email' class="form-control bg-body-secondary" id="formGroupExampleInput"
                                placeholder="seu@email.com">
                        </div>
                        <div class="col-auto text-start fw-bold">
                            <label for="inputPassword6" class="col-form-label">Senha</label>
                        </div>
                        <div class="col-auto">
                            <input type="password" id="inputPassword6" wire:model='password' class="form-control bg-body-secondary mb-3 ps-2"
                                aria-describedby="passwordHelpInline">
                   
                        <button type='submit' class="btn btn-primary input-group mb-3">Entrar</button>
                        </form>

                        <a link href="C:\Users\Aluno\Desktop\UNEQUAL WAITING\confirmacaoEmail.html">Esqueceu sua
                            senha?</a>
                    </div>
                </div>
                </div>
        </section>
    </div>

