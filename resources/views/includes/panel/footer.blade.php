<footer class="footer">
        <div class="row align-items-center justify-content-xl-between">
          <div class="col-xl-6">
            <div class="copyright text-center text-xl-left text-muted">
              &copy; 2018 <a href="#" class="font-weight-bold ml-1" >{{ config('app.name') }}</a>
            </div>
          </div>
<div style="position: fixed; bottom: 20px; left: 20px; z-index: 9999; display: flex; gap: 5px;">
    <button id="font-small" class="btn btn-sm text-white" style="background: linear-gradient(45deg, #6f42c1, #007bff);" aria-label="Reducir texto">A</button>
    <button id="font-normal" class="btn btn-sm text-white" style="background: linear-gradient(45deg, #007bff, #6f42c1);" aria-label="Texto normal">A</button>
    <button id="font-large" class="btn btn-sm text-white" style="background: linear-gradient(45deg, #6f42c1, #007bff);" aria-label="Aumentar texto">A</button>
</div>

          <div class="col-xl-6">
            <ul class="nav nav-footer justify-content-center justify-content-xl-end">
              
              <li class="nav-item">
                <a href="#" class="nav-link">¿Quienes Somos?</a>
              </li>
              
            </ul>
          </div>
        </div>
        <script src="{{asset('js/AAA/buttonsA.js')}}"></script>
      </footer>