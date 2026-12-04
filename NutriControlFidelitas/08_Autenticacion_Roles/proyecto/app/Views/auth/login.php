<section class="page-title"><p class="eyebrow">P08 &middot; Autenticaci&oacute;n</p>
  <h2>Acceso a NutriControl</h2>
  <p>La pantalla de acceso es una vista parcial; el documento principal no se recarga.</p>
</section>
<section class="panel" style="max-width:540px">
  <h3>Iniciar sesi&oacute;n</h3>
  <form class="js-ajax-form" data-action="entrar">
    <div class="form-field"><label for="usuario-login">Usuario</label>
      <input id="usuario-login" name="usuario" maxlength="90" required autocomplete="username" placeholder="nutri.demo o paciente.demo"></div>
    <div class="form-field"><label for="clave-login">Contrase&ntilde;a</label>
      <input id="clave-login" name="clave" type="password" required autocomplete="current-password"></div>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Entrar</button></div>
  </form>
  <p class="alert-note">Cuentas ficticias para localhost. Las credenciales figuran en la gu&iacute;a de instalaci&oacute;n.</p>
</section>
