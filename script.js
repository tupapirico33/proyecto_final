function filtrarAlumnos(){

    let texto = document
    .getElementById("buscarAlumno")
    .value
    .toLowerCase();

    let opciones = document.querySelectorAll(
    "select[name='id'] option"
    );

    opciones.forEach(op => {

        let nombre = op.text.toLowerCase();

        if(nombre.includes(texto)){

            op.hidden = false;

        }else{

            op.hidden = true;
        }
    });
}

function filtrarProfesores(){

    let texto = document
    .getElementById("buscarProfesor")
    .value
    .toLowerCase();

    let selects = document.querySelectorAll("select");

    let opciones = selects[1].options;

    for(let i = 0; i < opciones.length; i++){

        let nombre = opciones[i]
        .text
        .toLowerCase();

        if(nombre.includes(texto)){

            opciones[i].hidden = false;

        }else{

            opciones[i].hidden = true;
        }
    }
}