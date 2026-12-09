'use strict';

/**
 * Mapa de la práctica: panel de cada región, pistas progresivas, avance guardado y carreteras.
 * Sin dependencias. Los datos llegan en <script id="datos-mapa"> (los genera index.php).
 */
class MapaPractica {
  constructor(datos, raizDocumento) {
    this.datos = datos;
    this.documento = raizDocumento;
    this.claveAlmacen = 'cifp-mapa-huecos-hechos';
    this.regionPorId = new Map(datos.regiones.map((region) => [region.id, region]));
    this.zonaPorId = new Map(datos.zonas.map((zona) => [zona.id, zona]));
    this.regionDeHueco = new Map();
    datos.regiones.forEach((region) => region.huecos.forEach((hueco) => this.regionDeHueco.set(hueco.numero, region.id)));
    this.claveAlmacenPistas = 'cifp-mapa-pistas-vistas';
    this.huecosHechos = this.leerAvance();
    this.pistasVistas = this.leerPistasVistas();
    this.regionActual = null;

    this.panel = this.documento.getElementById('panel');
    this.svg = this.documento.querySelector('svg.mapa');
    this.capaCarreteras = this.documento.getElementById('carreteras');
    this.textoBienvenida = this.panel.innerHTML;
  }

  iniciar() {
    this.rellenarListaZonas();
    this.conectarMapa();
    this.conectarBuscador();
    this.conectarItinerario();
    this.conectarImagenAmpliada();
    this.actualizarAvance();
    this.panel.addEventListener('click', (evento) => {
      if (evento.target.closest('[data-accion="reiniciar"]')) {
        this.reiniciarAvance();
      }
    });
    window.addEventListener('hashchange', () => this.irSegunHash());
    this.irSegunHash();
  }

  // ---------- avance (localStorage) ----------
  leerAvance() {
    try {
      return new Set(JSON.parse(localStorage.getItem(this.claveAlmacen) || '[]'));
    } catch (error) {
      return new Set();
    }
  }

  guardarAvance() {
    try {
      localStorage.setItem(this.claveAlmacen, JSON.stringify([...this.huecosHechos]));
    } catch (error) {
      /* sin almacenamiento: el avance dura lo que dure la página */
    }
  }

  /** Cuántas pistas ha descubierto ya la persona en cada hueco: { numeroDeHueco: cantidad }. */
  leerPistasVistas() {
    try {
      return JSON.parse(localStorage.getItem(this.claveAlmacenPistas) || '{}');
    } catch (error) {
      return {};
    }
  }

  guardarPistasVistas() {
    try {
      localStorage.setItem(this.claveAlmacenPistas, JSON.stringify(this.pistasVistas));
    } catch (error) {
      /* sin almacenamiento: las pistas vistas duran lo que dure la página */
    }
  }

  reiniciarAvance() {
    if (!confirm('¿Borrar los huecos marcados y las pistas descubiertas?')) {
      return;
    }
    this.huecosHechos = new Set();
    this.pistasVistas = {};
    this.guardarAvance();
    this.guardarPistasVistas();
    this.actualizarAvance();
    this.cerrarRegion();
  }

  alternarHueco(numero, hecho) {
    if (hecho) {
      this.huecosHechos.add(numero);
    } else {
      this.huecosHechos.delete(numero);
    }
    this.guardarAvance();
    this.actualizarAvance();
  }

  actualizarAvance() {
    const total = this.datos.totalHuecos;
    this.documento.getElementById('avance-texto').textContent = `${this.huecosHechos.size} / ${total}`;
    this.documento.getElementById('avance-relleno').style.width = `${(this.huecosHechos.size / total) * 100}%`;

    this.datos.regiones.forEach((region) => {
      const grupo = this.svg.querySelector(`[data-region="${region.id}"]`);
      if (!grupo || region.huecos.length === 0) {
        return;
      }
      const hechos = region.huecos.filter((hueco) => this.huecosHechos.has(hueco.numero)).length;
      const barra = grupo.querySelector('.progreso');
      barra.setAttribute('width', String((barra.dataset.ancho * hechos) / region.huecos.length));
      grupo.classList.toggle('completa', hechos === region.huecos.length);
      grupo.querySelector('.detalle').textContent = hechos === region.huecos.length
        ? '✓ completa'
        : `${grupo.querySelector('.detalle').dataset.subtitulo} · ${hechos}/${region.huecos.length}`;
    });
  }

  // ---------- mapa ----------
  conectarMapa() {
    // Pulsar en el agua (cualquier sitio del mapa que no sea una región) o la tecla Escape vuelve a la vista general.
    this.svg.addEventListener('click', (evento) => {
      if (this.regionActual !== null && !evento.target.closest('.region')) {
        this.cerrarRegion();
      }
    });
    this.documento.addEventListener('keydown', (evento) => {
      const hayDialogoAbierto = this.documento.querySelector('dialog[open]') !== null;
      if (evento.key === 'Escape' && this.regionActual !== null && !hayDialogoAbierto) {
        this.cerrarRegion();
      }
    });
    this.svg.querySelectorAll('.region').forEach((grupo) => {
      grupo.addEventListener('click', () => this.abrirRegion(grupo.dataset.region));
      grupo.addEventListener('keydown', (evento) => {
        if (evento.key === 'Enter' || evento.key === ' ') {
          evento.preventDefault();
          this.abrirRegion(grupo.dataset.region);
        }
      });
    });
  }

  abrirRegion(identificadorRegion, numeroHueco = null) {
    const region = this.regionPorId.get(identificadorRegion);
    if (!region) {
      return;
    }
    this.regionActual = region.id;
    this.documento.querySelector('.disposicion').classList.add('con-region');
    this.svg.querySelectorAll('.region').forEach((grupo) => {
      grupo.classList.toggle('seleccionada', grupo.dataset.region === region.id);
    });
    this.dibujarCarreteras(region.id);
    this.panel.innerHTML = this.construirPanelRegion(region);
    this.conectarPanelRegion(region);
    history.replaceState(null, '', `#${numeroHueco !== null ? 'hueco-' + numeroHueco : region.id}`);

    if (numeroHueco !== null) {
      const detalle = this.panel.querySelector(`[data-hueco="${numeroHueco}"]`);
      if (detalle) {
        detalle.open = true;
        detalle.classList.add('resaltado');
        detalle.scrollIntoView({ block: 'center', behavior: 'smooth' });
        setTimeout(() => detalle.classList.remove('resaltado'), 2200);
      }
    } else {
      this.panel.scrollTop = 0;
    }
  }

  cerrarRegion() {
    this.regionActual = null;
    this.documento.querySelector('.disposicion').classList.remove('con-region');
    this.svg.querySelectorAll('.region').forEach((grupo) => grupo.classList.remove('seleccionada', 'atenuada'));
    this.capaCarreteras.innerHTML = '';
    this.panel.innerHTML = this.textoBienvenida;
    this.rellenarListaZonas();
    history.replaceState(null, '', location.pathname + location.search);
  }

  irSegunHash() {
    const hash = decodeURIComponent(location.hash.slice(1));
    if (hash.startsWith('hueco-')) {
      this.irAHueco(Number(hash.slice(6)));
    } else if (this.regionPorId.has(hash)) {
      this.abrirRegion(hash);
    }
  }

  irAHueco(numero) {
    const identificadorRegion = this.regionDeHueco.get(numero);
    if (identificadorRegion) {
      this.abrirRegion(identificadorRegion, numero);
    }
  }

  // ---------- carreteras ----------
  conexionesDe(identificadorRegion) {
    return this.datos.conexiones
      .filter(([desde, hasta]) => desde === identificadorRegion || hasta === identificadorRegion)
      .map(([desde, hasta, texto]) => ({
        otra: desde === identificadorRegion ? hasta : desde,
        texto,
        saliente: desde === identificadorRegion,
      }));
  }

  dibujarCarreteras(identificadorRegion) {
    const vecinas = this.conexionesDe(identificadorRegion);
    const relacionadas = new Set([identificadorRegion, ...vecinas.map((conexion) => conexion.otra)]);
    this.svg.querySelectorAll('.region').forEach((grupo) => {
      grupo.classList.toggle('atenuada', !relacionadas.has(grupo.dataset.region));
    });

    const origen = this.datos.centros[identificadorRegion];
    let trazos = '';
    vecinas.forEach((conexion, posicion) => {
      const destino = this.datos.centros[conexion.otra];
      const medioX = (origen.x + destino.x) / 2;
      const medioY = (origen.y + destino.y) / 2;
      // Un pequeño arco, distinto para cada carretera, para que no se tapen entre sí.
      const curva = ((posicion % 2 === 0 ? 1 : -1) * (14 + (posicion % 3) * 6));
      const controlX = medioX - ((destino.y - origen.y) / 100) * curva;
      const controlY = medioY + ((destino.x - origen.x) / 100) * curva;
      const recorrido = `M${origen.x},${origen.y} Q${controlX},${controlY} ${destino.x},${destino.y}`;
      trazos += `<path class="cuneta" d="${recorrido}"/><path d="${recorrido}"/>`
        + `<circle cx="${destino.x}" cy="${destino.y}" r="5"/>`;
    });
    this.capaCarreteras.innerHTML = trazos + `<circle cx="${origen.x}" cy="${origen.y}" r="7"/>`;
  }

  // ---------- panel de región ----------
  nombreCapa(capa) {
    return { core: 'Core', modelo: 'Modelo', controlador: 'Controlador', vista: 'Vista', bd: 'Base de datos', apuntes: 'Apuntes' }[capa] || capa;
  }

  /** Convierte `código` en <code> tras escapar el HTML, y **negrita** en <strong>. */
  formatear(texto) {
    const escapado = String(texto)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    return escapado
      .replace(/`([^`]+)`/g, '<code>$1</code>')
      .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
      .replace(/\*([^*]+)\*/g, '<em>$1</em>');
  }

  escapar(texto) {
    return String(texto).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  construirPanelRegion(region) {
    const zona = this.zonaPorId.get(region.zona);
    let html = `<p><button type="button" class="enlace" data-accion="volver">← Cómo leer el mapa</button></p>`
      + `<h2>${this.escapar(region.nombre)}</h2>`
      + `<span class="etiqueta-capa capa-${region.capa}">${this.nombreCapa(region.capa)}</span>`
      + `<span class="vacio">Zona: ${this.escapar(zona.nombre)}</span>`
      + `<p class="archivo"><code>${this.escapar(region.archivo)}</code></p>`
      + `<p>${this.formatear(region.resumen)}</p>`;

    if (region.imagen) {
      html += `<img class="imagen-region" src="assets/img/pantallas/${this.escapar(region.imagen)}" alt="Imagen de ejemplo de la pantalla ${this.escapar(region.nombre)}, con los huecos numerados">`
        + `<p class="pie-imagen">Imagen de ejemplo. Cada número rojo es el de un hueco (<code>TODO N</code>): marca dónde se imprime. Pulsa para ampliar.</p>`;
    }

    if (region.contenido.length > 0) {
      html += `<div class="apunte">${this.construirApunte(region.contenido)}</div>`;
    } else if (region.huecos.length === 0) {
      html += `<p class="sin-huecos">Esta región no tiene huecos: ya está hecha o es solo de consulta.</p>`;
    } else {
      html += `<h3>Huecos (${region.huecos.length})</h3>`;
      region.huecos.forEach((hueco) => {
        html += this.construirHueco(hueco);
      });
    }

    const conexiones = this.conexionesDe(region.id);
    if (conexiones.length > 0) {
      html += `<h3>Conectada con</h3><ul class="conexiones">`;
      conexiones.forEach((conexion) => {
        const otra = this.regionPorId.get(conexion.otra);
        html += `<li>${conexion.saliente ? '→' : '←'} <button type="button" class="enlace" data-ir="${this.escapar(otra.id)}">${this.escapar(otra.nombre)}</button> `
          + `<small>${this.escapar(conexion.texto)}</small></li>`;
      });
      html += `</ul>`;
    }
    return html;
  }

  /** Bloques de un apunte: ['titulo'|'p'|'lista'|'codigo' => contenido]. */
  construirApunte(bloques) {
    return bloques.map((bloque) => {
      if (bloque.titulo !== undefined) {
        return `<h3>${this.formatear(bloque.titulo)}</h3>`;
      }
      if (bloque.p !== undefined) {
        return `<p>${this.formatear(bloque.p)}</p>`;
      }
      if (bloque.lista !== undefined) {
        return `<ul>${bloque.lista.map((elemento) => `<li>${this.formatear(elemento)}</li>`).join('')}</ul>`;
      }
      return `<pre><code>${this.escapar(bloque.codigo)}</code></pre>`;
    }).join('');
  }

  construirHueco(hueco) {
    const hecho = this.huecosHechos.has(hueco.numero);
    const pistasVistas = this.pistasVistas[hueco.numero] || 0;
    let pistas = '';
    hueco.pistas.forEach((pista, posicion) => {
      if (posicion < pistasVistas) {
        pistas += `<div class="pista abierta" data-pista="${posicion}">`
          + `<strong>Pista ${posicion + 1} de ${hueco.pistas.length}</strong>`
          + `<div class="texto-pista">${this.formatear(pista)}</div></div>`;
        return;
      }
      pistas += `<div class="pista" data-pista="${posicion}">`
        + `<button type="button" class="boton secundario" data-revelar="${posicion}" ${posicion > pistasVistas ? 'disabled' : ''}>Ver pista ${posicion + 1} de ${hueco.pistas.length}</button>`
        + `<div class="texto-pista" hidden>${this.formatear(pista)}</div></div>`;
    });
    return `<details class="hueco nivel-${hueco.nivel}${hecho ? ' hecho' : ''}" data-hueco="${hueco.numero}">`
      + `<summary><span class="numero">${hueco.numero}</span><span class="titulo-hueco">${this.formatear(hueco.titulo)}</span></summary>`
      + `<div class="cuerpo-hueco">`
      + `<p class="banda-nivel nivel-${hueco.nivel}"><strong>Nivel ${hueco.nivel} · ${this.escapar(this.datos.niveles[hueco.nivel].nombre)}</strong> ${this.escapar(this.datos.niveles[hueco.nivel].descripcion)}</p>`
      + `<p class="donde">${this.formatear(hueco.donde)}</p>`
      + `<p><strong>Qué hay que hacer:</strong> ${this.formatear(hueco.que_hacer)}</p>`
      + pistas
      + `<div class="probar"><strong>Cómo probarlo:</strong> ${this.formatear(hueco.probar)}</div>`
      + `<label class="marcar"><input type="checkbox" data-hecho="${hueco.numero}" ${hecho ? 'checked' : ''}> Hecho</label>`
      + `</div></details>`;
  }

  conectarPanelRegion(region) {
    this.panel.querySelector('[data-accion="volver"]').addEventListener('click', () => this.cerrarRegion());
    this.panel.querySelectorAll('[data-ir]').forEach((boton) => {
      boton.addEventListener('click', () => this.abrirRegion(boton.dataset.ir));
    });
    const imagen = this.panel.querySelector('.imagen-region');
    if (imagen) {
      imagen.addEventListener('click', () => this.ampliarImagen(imagen.src, imagen.alt));
    }
    this.panel.querySelectorAll('[data-revelar]').forEach((boton) => {
      boton.addEventListener('click', () => {
        const contenedor = boton.closest('.pista');
        contenedor.querySelector('.texto-pista').hidden = false;
        contenedor.classList.add('abierta');
        const numeroHueco = Number(contenedor.closest('.hueco').dataset.hueco);
        this.pistasVistas[numeroHueco] = Number(boton.dataset.revelar) + 1;
        this.guardarPistasVistas();
        boton.replaceWith(Object.assign(document.createElement('strong'), { textContent: boton.textContent.replace('Ver ', '').replace(/^p/, 'P') }));
        // La siguiente pista queda disponible cuando se ha leído la anterior.
        const siguiente = contenedor.nextElementSibling;
        const botonSiguiente = siguiente && siguiente.querySelector('[data-revelar]');
        if (botonSiguiente) {
          botonSiguiente.disabled = false;
        }
      });
    });
    this.panel.querySelectorAll('[data-hecho]').forEach((casilla) => {
      casilla.addEventListener('change', () => {
        this.alternarHueco(Number(casilla.dataset.hecho), casilla.checked);
        casilla.closest('.hueco').classList.toggle('hecho', casilla.checked);
      });
    });
  }

  // ---------- bienvenida, buscador, itinerario ----------
  rellenarListaZonas() {
    const lista = this.documento.getElementById('lista-zonas');
    if (!lista) {
      return;
    }
    lista.innerHTML = this.datos.zonas.map((zona) => {
      const regiones = this.datos.regiones.filter((region) => region.zona === zona.id);
      const enlaces = regiones.map((region) => `<button type="button" class="enlace" data-ir="${this.escapar(region.id)}">${this.escapar(region.nombre)}</button>`).join(', ');
      return `<li><strong>${this.escapar(zona.nombre)}</strong>: ${this.formatear(zona.descripcion)}<br>${enlaces}</li>`;
    }).join('');
    lista.querySelectorAll('[data-ir]').forEach((boton) => {
      boton.addEventListener('click', () => this.abrirRegion(boton.dataset.ir));
    });
  }

  conectarBuscador() {
    const campo = this.documento.getElementById('buscador');
    campo.addEventListener('keydown', (evento) => {
      if (evento.key !== 'Enter') {
        return;
      }
      const consulta = campo.value.trim().toLowerCase();
      if (/^\d+$/.test(consulta)) {
        const numero = Number(consulta);
        if (this.regionDeHueco.has(numero)) {
          this.irAHueco(numero);
          return;
        }
      }
      const coincidencia = this.datos.regiones.find((region) => region.nombre.toLowerCase().includes(consulta) || region.id.includes(consulta));
      if (coincidencia && consulta !== '') {
        this.abrirRegion(coincidencia.id);
      }
    });
  }

  expandirHuecos(elementos) {
    const numeros = [];
    elementos.forEach((elemento) => {
      const [desde, hasta] = Array.isArray(elemento) ? elemento : [elemento, elemento];
      for (let numero = desde; numero <= hasta; numero++) {
        numeros.push(numero);
      }
    });
    return numeros;
  }

  /** Nivel (1 a 4) de un hueco, a partir de las regiones. */
  nivelDeHueco(numeroHueco) {
    const region = this.regionPorId.get(this.regionDeHueco.get(numeroHueco));
    return region.huecos.find((hueco) => hueco.numero === numeroHueco).nivel;
  }

  /** Itinerario agrupado en un panel por nivel: cabecera con su nombre y avance, y debajo sus etapas. */
  construirItinerario() {
    return Object.entries(this.datos.niveles).map(([numeroNivel, nivel]) => {
      const etapas = this.datos.itinerario.filter((etapa) => String(etapa.nivel) === numeroNivel);
      const huecosDelNivel = etapas.flatMap((etapa) => this.expandirHuecos(etapa.huecos));
      const hechos = huecosDelNivel.filter((numero) => this.huecosHechos.has(numero)).length;
      const itemsEtapas = etapas.map((etapa) => {
        const botones = this.expandirHuecos(etapa.huecos).map((numero) =>
          `<button type="button" data-hueco-ir="${numero}" class="${this.huecosHechos.has(numero) ? 'hecho' : ''}">${numero}</button>`).join('');
        return `<li><strong>${this.escapar(etapa.titulo)}</strong><span class="motivo">${this.escapar(etapa.motivo)}</span><div class="numeros-etapa">${botones}</div></li>`;
      }).join('');
      return `<section class="panel-nivel nivel-${numeroNivel}">`
        + `<header class="cabecera-nivel nivel-${numeroNivel}"><strong>Nivel ${numeroNivel} · ${this.escapar(nivel.nombre)}</strong>`
        + `<span class="avance-nivel">${hechos} / ${huecosDelNivel.length} huecos</span>`
        + `<span class="descripcion-nivel">${this.escapar(nivel.descripcion)}</span></header>`
        + `<ol>${itemsEtapas}</ol></section>`;
    }).join('');
  }

  conectarItinerario() {
    const dialogo = this.documento.getElementById('itinerario');
    const contenedor = this.documento.getElementById('itinerario-lista');
    const abrir = () => {
      contenedor.innerHTML = this.construirItinerario();
      contenedor.querySelectorAll('[data-hueco-ir]').forEach((boton) => {
        boton.addEventListener('click', () => {
          dialogo.close();
          this.irAHueco(Number(boton.dataset.huecoIr));
        });
      });
      dialogo.showModal();
    };
    this.documento.getElementById('abrir-itinerario').addEventListener('click', abrir);
    if (location.hash === '#itinerario') {
      abrir();
    }
  }

  conectarImagenAmpliada() {
    this.dialogoImagen = this.documento.getElementById('imagen-ampliada');
    this.dialogoImagen.addEventListener('click', (evento) => {
      if (evento.target === this.dialogoImagen) {
        this.dialogoImagen.close();
      }
    });
  }

  ampliarImagen(origen, descripcion) {
    const imagen = this.documento.getElementById('imagen-ampliada-img');
    imagen.src = origen;
    imagen.alt = descripcion;
    this.dialogoImagen.showModal();
  }
}

new MapaPractica(JSON.parse(document.getElementById('datos-mapa').textContent), document).iniciar();
