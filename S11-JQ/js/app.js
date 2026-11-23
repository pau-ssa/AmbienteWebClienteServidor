$(document).ready(function(){

    // ================================================================
    // DEMOSTRACION 01: EVENTOS, text() Y html()
    // ================================================================
    $("#btnCambiarTexto").on("click",function(){
        $("#mensajeTexto").text("El texto fue actualizado desde jq.");
    })

    $("#btnCambiarHtml").on("click",function(){
        $("#mensajeHtml").html("<strong>Contenido destacado</strong> con una etiqueta HTML");
    })

    $("#btnConsultarServidor").on("click",function(){
        $.ajax({
            url:"http://localhost/semana_11/",
            type: "GET",
            dataType: "text",
            beforeSend: function(){
                $("#cargando").show();
                $("#mensajeServidor").empty();
                $("#btnConsultarServidor").prop("disabled",true);        
            },
            success: function(respuesta){
                $("#mensajeServidor").html(respuesta);
            },
            error: function(xhr,estado,error){
                $("#mensajeServidor").text("Error al server "+xhr.status);
                console.error("Error: ",error);
            },
            complete: function(){
                $("#cargando").hide();
                $("#btnConsultarServidor").prop("disabled",false); 
            }
        });
    })

     // ================================================================
    // DEMOSTRACION 02: EVENTO input, val() Y text()
    // ================================================================
    // El evento input ocurre mientras se escribe, pega o elimina contenido.
    $("#nombreAlumno").on("input", function () {
        // 'this' es el campo que produjo el evento.
        // .val() lee su valor y trim() (JavaScript nativo) quita espacios extremos.
        const nombre = $(this).val().trim();

        if (nombre === "") {
            $("#saludo").text("Escriba un nombre para generar un saludo.");
        } else {
            // .text() trata el nombre como texto, no como codigo HTML.
            $("#saludo").text("Bienvenido/a al laboratorio, " + nombre + ".");
        }
    });

    // ================================================================
    // DEMOSTRACION 03: append(), prepend() Y empty()
    // ================================================================
    // Funcion auxiliar: construye UN elemento <li> con texto seguro.
    function construirElementoLista() {
        const actividad = $("#nuevaTarea").val().trim();

        if (actividad === "") {
            $("#estadoLista").text("Primero escriba una actividad.");
            return null;
        }

        // Se crea un <li> y se introduce el texto sin interpretarlo como HTML.
        return $("<li></li>").text(actividad);
    }

    $("#btnAgregarFinal").on("click", function () {
        const elemento = construirElementoLista();
        if (elemento === null) return;

        $("#listaTareas").append(elemento);
        $("#nuevaTarea").val("");
        $("#estadoLista").text("La actividad se agregó al final de la lista.");
    });

    $("#btnAgregarInicio").on("click", function () {
        const elemento = construirElementoLista();
        if (elemento === null) return;

        $("#listaTareas").prepend(elemento);
        $("#nuevaTarea").val("");
        $("#estadoLista").text("La actividad se agregó al inicio de la lista.");
    });

    $("#btnVaciarLista").on("click", function () {
        $("#listaTareas").empty();
        $("#estadoLista").text("Se eliminaron los elementos internos de la lista.");
    });

    // ================================================================
    // DEMOSTRACION 04: css()
    // ================================================================

    $("#btnFondo").on("click", function () {
        $("#tarjetaEstilo").css({
            "background-color": "#dceaf8",
            "color": "#123f7a"
        });
    });

    $("#btnBorde").on("click", function () {
        $("#tarjetaEstilo").css("border", "3px solid #20b8c7");
    });

    $("#btnRestaurarCss").on("click", function () {
        // La cadena vacia elimina el estilo en linea y vuelve al CSS del archivo.
        $("#tarjetaEstilo").css({
            "background-color": "",
            "color": "",
            "border": ""
        });
    });

    // ================================================================
    // DEMOSTRACION 05: addClass(), removeClass() Y toggleClass()
    // ================================================================

    $("#btnAgregarClase").on("click", function () {
        $("#tarjetaClases").addClass("destacada");
    });

    $("#btnQuitarClase").on("click", function () {
        $("#tarjetaClases").removeClass("destacada");
    });

    $("#btnAlternarClase").on("click", function () {
        $("#tarjetaClases").toggleClass("destacada");
    });

    // ================================================================
    // DEMOSTRACION 06: attr()
    // ================================================================

    $("#btnCambiarAtributo").on("click", function () {
        $("#enlaceAtributo").attr("title", "Título modificado desde jQuery");
        $("#salidaAtributo").text("Se cambió el atributo title. Ahora léalo con el otro botón.");
    });

    $("#btnLeerAtributo").on("click", function () {
        const titulo = $("#enlaceAtributo").attr("title");
        $("#salidaAtributo").text("Valor actual de title: " + titulo);
    });

    // ================================================================
    // DEMOSTRACION 07: prop()
    // ================================================================

    $("#btnDeshabilitar").on("click", function () {
        $("#campoEditable").prop("disabled", true);
        $("#estadoCampo").text("Estado actual: deshabilitado.");
    });

    $("#btnHabilitar").on("click", function () {
        $("#campoEditable").prop("disabled", false);
        $("#estadoCampo").text("Estado actual: habilitado.");
    });

    // ================================================================
    // DEMOSTRACION 08: show(), hide() Y toggle()
    // ================================================================

    $("#btnMostrar").on("click", function () {
        $("#panelVisible").show();
    });

    $("#btnOcultar").on("click", function () {
        $("#panelVisible").hide();
    });

    $("#btnAlternarVisibilidad").on("click", function () {
        $("#panelVisible").toggle();
    });







})