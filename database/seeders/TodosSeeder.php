<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Municipalidad;
use App\Models\Formulario;

use App\Models\Criterio;
use App\Models\Pregunta;

class TodosSeeder extends Seeder
{
    public function run(): void
    {
        // =========================
        // 1) Usuarios / Municipios
        // =========================
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.cl',
            'password' => Hash::make('123'),
            'tipo' => '1',
            'muni' => 'Administrador',
        ]);

        User::create([
            'name' => 'Municipalidad Chillán',
            'email' => 'muni@chillan.cl',
            'password' => Hash::make('123'),
            'tipo' => '2',
            'muni' => 'Chillán',
            'id_muni' => 2,
        ]);

        User::create([
            'name' => 'Municipalidad Bulnes',
            'email' => 'muni@bulnes.cl',
            'password' => Hash::make('123'),
            'tipo' => '2',
            'muni' => 'Bulnes',
            'id_muni' => 1,
        ]);

        User::create([
            'name' => 'Secretaria Bulnes',
            'email' => 'tra@bulnes.cl',
            'password' => Hash::make('123'),
            'tipo' => '3',
            'muni' => 'Bulnes',
            'id_muni' => 1,
        ]);

        User::create([
            'name' => 'Secretario Chillán',
            'email' => 'tra@chillan.cl',
            'password' => Hash::make('123'),
            'tipo' => '3',
            'muni' => 'Chillán',
            'id_muni' => 2,
        ]);

        Municipalidad::create(['nombre' => 'Bulnes']);  // id=1
        Municipalidad::create(['nombre' => 'Chillán']); // id=2

        // =========================
        // 2) Estructura: criterio + pregunta principal + subpreguntas (con opciones/puntaje)
        // =========================
        $data = [
            [
                'nombre' => 'Accesibilidad',
                'importancia' => 5.0,
                'ponderacion' => 9.44,
                'principal' => [
                    'enunciado' => '¿Qué tan accesible estará el documento una vez cargado al portal de datos abiertos del municipio?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿Se podrá acceder al documento sin necesidad de registro ni inicio de sesión?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                    [
                        'enunciado' => '¿El documento es accesible desde diferentes dispositivos (PC, móvil, tablet) con igual funcionalidad?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                    [
                        'enunciado' => '¿Se puede acceder al documento con una cantidad menor a 3 clicks?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Actualidad',
                'importancia' => 4.6,
                'ponderacion' => 9.63,
                'principal' => [
                    'enunciado' => '¿Qué tan actualizada es la información presentada en el documento subido al portal de datos abiertos del municipio?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿La información se actualizó en un período igual o menor a los últimos 6 meses?',
                        'opciones' => [
                            ['texto' => 'Al día', 'puntaje' => 1.66],
                            ['texto' => '+6 meses', 'puntaje' => 0.80],
                            ['texto' => 'Muy antigua', 'puntaje' => 0.33],
                        ],
                    ],
                    [
                        'enunciado' => '¿El documento indica explícitamente la fecha de su última actualización?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                    [
                        'enunciado' => '¿Los contenidos reflejan hechos o datos acordes y verificables al periodo en que corresponden?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'Parcialmente', 'puntaje' => 0.80],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Completitud',
                'importancia' => 4.8,
                'ponderacion' => 7.78,
                'principal' => [
                    'enunciado' => '¿El documento proporciona toda la información relevante requerida sobre el tema en cuestión?',
                    'opciones' => [
                        ['texto' => 'Sí', 'puntaje' => 5.0],
                        ['texto' => 'Parcialmente', 'puntaje' => 3.0],
                        ['texto' => 'No', 'puntaje' => 1.0],
                    ],
                ],
                'subpreguntas' => [],
            ],
            [
                'nombre' => 'Comprensibilidad',
                'importancia' => 4.7,
                'ponderacion' => 8.89,
                'principal' => [
                    'enunciado' => '¿Qué tan legible y fácil de entender son los datos que se incluyen en el documento?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿Se presentan leyendas, glosarios o notas que contextualizan los datos?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿El documento utiliza un tamaño de letra, contraste y calidad de figuras que permiten su lectura clara y sin dificultad?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Confidencialidad',
                'importancia' => 5.0,
                'ponderacion' => 4.33,
                'principal' => [
                    'enunciado' => '¿Qué tan confidencial es la información sensible en el documento asociada al municipio?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿Se aplican técnicas de seguridad como “Sólo acceso para usuarios autorizados (ej. Clave de acceso, token, etc.)”?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => 'Si el acceso es solamente para usuarios autorizados, ¿Se otorga una clave provisoria para su debida lectura?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿Se declara explícitamente el cumplimiento de la ley de protección de datos personales?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Conformidad',
                'importancia' => 4.2,
                'ponderacion' => 9.04,
                'principal' => [
                    'enunciado' => '¿El documento cumple con los estándares de calidad establecidos por el municipio?',
                    'opciones' => [
                        ['texto' => 'Sí', 'puntaje' => 5.0],
                        ['texto' => 'Parcialmente', 'puntaje' => 3.0],
                        ['texto' => 'No', 'puntaje' => 1.0],
                    ],
                ],
                'subpreguntas' => [],
            ],
            [
                'nombre' => 'Consistencia',
                'importancia' => 4.3,
                'ponderacion' => 8.88,
                'principal' => [
                    'enunciado' => '¿Qué tan coherente es la estructura y formato del documento?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El formato y estilo del documento se mantienen uniformes en todas las secciones?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿Los títulos y subtítulos siguen una estructura lógica y clara?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Credibilidad',
                'importancia' => 5.0,
                'ponderacion' => 4.33,
                'principal' => [
                    'enunciado' => '¿El documento incluye referencias o respaldos que permiten verificar la información presentada?',
                    'opciones' => [
                        ['texto' => 'Sí', 'puntaje' => 5.0],
                        ['texto' => 'Parcialmente', 'puntaje' => 3.0],
                        ['texto' => 'No', 'puntaje' => 1.0],
                    ],
                ],
                'subpreguntas' => [],
            ],
            [
                'nombre' => 'Disponibilidad',
                'importancia' => 4.9,
                'ponderacion' => 8.55,
                'principal' => [
                    'enunciado' => '¿Qué tan disponible está el documento con su información para ser leído por el público en general?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento está accesible 24/7 sin interrupciones?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                    [
                        'enunciado' => '¿El acceso requiere permisos especiales o trámites adicionales?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 0.33],
                            ['texto' => 'No', 'puntaje' => 1.66],
                        ],
                    ],
                    [
                        'enunciado' => '¿El archivo puede descargarse y abrirse sin errores?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 1.66],
                            ['texto' => 'No', 'puntaje' => 0.33],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Eficiencia',
                'importancia' => 4.1,
                'ponderacion' => 6.92,
                'principal' => [
                    'enunciado' => '¿En qué nivel el documento subido al portal de datos abiertos del municipio es de tamaño razonable y se descarga rápidamente?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento se puede descargar completamente en menos de 5 segundos con conexión estándar?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿El tamaño del archivo es menor a 5 MB o está optimizado para descarga rápida?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Exactitud',
                'importancia' => 4.0,
                'ponderacion' => 7.27,
                'principal' => [
                    'enunciado' => '¿Cómo evalúa la precisión de los datos y la cantidad de errores de la información en el documento?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento está libre de errores, inconsistencias o contradicciones internas?',
                        'opciones' => [
                            ['texto' => 'No hay errores', 'puntaje' => 2.5],
                            ['texto' => 'Hay errores', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿La información del documento coincide con los registros oficiales municipales?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Portabilidad',
                'importancia' => 4.7,
                'ponderacion' => 2.02,
                'principal' => [
                    'enunciado' => '¿En qué nivel pueden acceder al documento otros sistemas ajenos al municipio?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento está en un formato estándar (CSV, JSON, XLSX)?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿Puede ser leído sin software propietario?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Precisión',
                'importancia' => 5.0,
                'ponderacion' => 3.96,
                'principal' => [
                    'enunciado' => '¿La información corresponde de manera precisa a los datos reales existentes con los niveles de detalle adecuado?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿Se especifican unidades de medida o escalas con claridad?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿Se evita la ambigüedad o generalización excesiva?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Recuperabilidad',
                'importancia' => 4.7,
                'ponderacion' => 3.81,
                'principal' => [
                    'enunciado' => '¿En qué medida el documento puede ser recuperado fácilmente por los usuarios al buscarlo en el portal de transparencia municipal?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento aparece al buscar por palabras clave relevantes?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿Está etiquetado o clasificado correctamente en el portal?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
            [
                'nombre' => 'Trazabilidad',
                'importancia' => 4.9,
                'ponderacion' => 3.17,
                'principal' => [
                    'enunciado' => '¿Qué tan accesible y/o verificable es la fuente de información del documento presentado?',
                    'opciones' => null,
                ],
                'subpreguntas' => [
                    [
                        'enunciado' => '¿El documento indica explícitamente la fuente u origen de los datos?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                    [
                        'enunciado' => '¿La fuente mencionada puede verificarse o consultarse en otro medio oficial?',
                        'opciones' => [
                            ['texto' => 'Sí', 'puntaje' => 2.5],
                            ['texto' => 'No', 'puntaje' => 0.5],
                        ],
                    ],
                ],
            ],
        ];

        // =========================
        // 3) Inserción en BD
        // =========================
        foreach ($data as $item) {
            $criterio = Criterio::create([
                'nombre' => $item['nombre'],
                'importancia' => $item['importancia'],
                'ponderacion' => $item['ponderacion'],
            ]);

            $principal = Pregunta::create([
                'criterio_id' => $criterio->id,
                'parent_id' => null,
                'tipo' => 'principal',
                'enunciado' => $item['principal']['enunciado'],
                'opciones' => $item['principal']['opciones'],
                'orden' => 1,
            ]);

            foreach ($item['subpreguntas'] as $k => $sub) {
                Pregunta::create([
                    'criterio_id' => $criterio->id,
                    'parent_id' => $principal->id,
                    'tipo' => 'subpregunta',
                    'enunciado' => $sub['enunciado'],
                    'opciones' => $sub['opciones'],
                    'orden' => $k + 2,
                ]);
            }
        }

        // =========================
        // 4) Formularios
        // =========================
        Formulario::create(['municipalidad_id' => 1]);
        //Formulario::create(['municipalidad_id' => 2]);

        // Nota: ideal es relacionar Formularios con Criterios (formulario_criterio),
        // no con Preguntas sueltas. Si mantienes formulario_pregunta, igual puedes:
        // $formulario->preguntas()->attach(Pregunta::where('tipo','principal')->pluck('id'));
    }
}
