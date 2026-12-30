<form class="buscar" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="oculto" for="buscar">Buscar en el portal</label>
	<input id="buscar" type="search" name="s" placeholder="Buscar" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
	<button type="submit" aria-label="Buscar"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="8.5" cy="8.5" r="6"/><path d="m13 13 5 5"/></svg></button>
</form>
