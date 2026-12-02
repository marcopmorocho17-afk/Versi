<?php
declare(strict_types=1);

date_default_timezone_set(getenv('CALENDAR_TIMEZONE') ?: 'America/Guayaquil');

const CALENDAR_YEAR = 2026;
$staticExport = getenv('VERSI_STATIC_EXPORT') === '1';

$surprises = [
    1 => ['Para Carolina', 'Carolina, quería empezar este calendario diciéndote algo que a veces siento tan grande que no me cabe en un mensaje: me haces muy feliz. Aunque por ahora haya kilómetros entre nosotros, quiero que cada día de diciembre encuentres aquí un pedacito de mi cariño, como si te dejara una notita antes de dormir. Gracias por estar en mi vida, por tu forma de ser y por hacer que incluso los días comunes tengan algo bonito. Esta es nuestra primera Navidad juntos, y me emociona pensar que es apenas el comienzo de muchos recuerdos. Te quiero con todo mi corazón, Caro.', 'distance'],
    2 => ['El Encuentro Nacional MJS', 'A veces vuelvo con la memoria al Encuentro Nacional MJS y me cuesta creer que entre tantas personas y tantos momentos haya encontrado a alguien tan especial como tú. No sabía entonces todo lo que iba a significar conocerte, pero sí recuerdo que quería compartir ese tiempo contigo, estar cerca y seguir descubriendo quién eras. Ese encuentro no fue solamente un recuerdo bonito: fue el comienzo de una historia que hoy guardo con muchísimo cariño. Cuando mires nuestra foto, acuérdate de que para mí ese día tiene algo mágico: fue el día en que nuestros caminos empezaron a acercarse.', 'private-photo'],
    3 => ['Nuestra canción', 'Hay canciones que, sin avisar, consiguen hacerme pensar en ti. A veces basta una melodía para imaginar una llamada contigo, una conversación que se alarga o ese momento en que por fin podamos estar juntos sin una pantalla de por medio. Me gustaría que hoy elijas una canción que te recuerde a nosotros y me la compartas; quiero escucharla con atención y hacerla parte de nuestra pequeña historia. Y si algún día la oímos estando uno al lado del otro, voy a sonreír al recordar que también nos acompañó durante la distancia. Mientras tanto, cada nota lleva un poquito de lo mucho que te quiero.', 'music'],
    4 => ['Una cita a distancia', 'La distancia cambia la forma de tener una cita, pero no puede quitarme las ganas de compartir tiempo contigo. Me encantaría que hoy hagamos algo sencillo por videollamada: preparar algo rico, elegir una película o simplemente hablar hasta que se nos acaben los temas, aunque los dos sabemos que eso probablemente no pase. No necesito un plan perfecto; me basta con verte, escucharte y sentir que por un ratito el mundo se hace más pequeño. Gracias por regalarme tu tiempo incluso desde lejos. Ojalá esta sea una de muchas citas que algún día recordaremos sentados juntitos, sin depender de una pantalla.', 'video'],
    5 => ['Un día menos', 'Cada día que pasa es un día menos de espera y un paso más cerca de la etapa que tanto queremos vivir. Sé que terminar el bachillerato requiere esfuerzo y que a veces puede sentirse largo, pero no tienes que llevarlo todo pensando que estás sola: yo creo en ti y estoy alentándote desde aquí. No quiero apresurar lo que estamos construyendo; quiero que lleguemos a ese momento orgullosos de todo lo que superamos. Cuando la distancia se haga pesada, recuerda esto: hay alguien que te extraña, te admira y sueña con el día en que podamos compartir más de nuestra vida cara a cara. Ya falta menos, mi Carolina.', 'distance'],
    6 => ['Estoy orgulloso de ti', 'Quiero que hoy recuerdes lo orgulloso que estoy de ti. Veo cuánto te esfuerzas, cómo sigues avanzando con tus estudios y cómo persigues tus metas incluso cuando las cosas no son fáciles. Puede que tú no siempre notes todo lo que has logrado, pero yo sí veo a una chica valiente, capaz y llena de posibilidades. No tienes que ser perfecta ni tener todo resuelto para que te admire; me basta con ver la persona que eres y la dedicación que pones en lo que te importa. Sigue creyendo en ti, Caro. Yo voy a seguir creyendo contigo, celebrando cada paso y recordándote lo increíble que eres.', 'graduation'],
    7 => ['Un recuerdo del MJS', 'El Encuentro Nacional MJS se quedó guardado en un lugar muy especial de mi memoria porque allí te conocí. De todos los momentos que vivimos, el que más agradezco es haber tenido la oportunidad de acercarme a ti y descubrir esa forma tan tuya de hacer que todo se sienta más bonito. Me encantaría escuchar cuál es el recuerdo que tú guardas con más cariño de esos días; quizá cada uno recuerde detalles distintos, y eso también me gusta: ahora tenemos dos miradas sobre el comienzo de algo que compartimos. El mío siempre será haberte encontrado. Si pudiera volver, buscaría otra vez la manera de pasar tiempo contigo.', 'mjs'],
    8 => ['Cerquita, aunque lejos', 'Ojalá pudiera aparecer a tu lado ahora mismo para darte un abrazo de esos que hacen que por un momento todo esté bien. Como no puedo hacerlo todavía, te mando estas palabras para que te acompañen: no importa cuántos kilómetros haya entre nosotros, lo que siento por ti no se mide con un mapa. Me acuerdo de ti en los ratitos tranquilos, cuando algo me hace sonreír y cuando deseo contarte cómo me fue. La distancia es una parte de nuestra historia, pero no es toda nuestra historia. También somos las llamadas, la confianza, las ganas de vernos y todo el cariño que seguimos eligiendo cuidar.', 'distance'],
    9 => ['Nuestra foto favorita', 'Esta foto del Encuentro Nacional MJS significa mucho para mí porque guarda un instante real del comienzo de nuestra historia. No necesito tener un montón de fotos juntos para saber que ese recuerdo es valioso; esta imagen ya me basta para volver a ese momento y agradecer que coincidimos. Me gusta pensar que algún día podremos mirar esta foto desde el mismo lugar, recordar cuánto nos extrañábamos y reírnos de todas las veces que soñamos con estar cerca. Por ahora la guardo como una pequeña prueba de que algo muy bonito empezó allí. Gracias por formar parte de ese recuerdo y, sobre todo, por seguir formando parte de mi vida.', 'private-photo'],
    10 => ['Nuestro próximo paseo', 'Me gusta imaginar los planes sencillos que podremos hacer cuando tengamos más oportunidades de estar juntos: caminar sin mirar el reloj, descubrir un lugar nuevo, compartir algo rico o sentarnos a conversar de todo y de nada. No hace falta que sea un viaje enorme ni que salga como en una película; cualquier lugar será especial si puedo recorrerlo contigo. Hoy quiero que cada uno piense en un sitio al que le gustaría ir con el otro y lo guardemos como una promesa bonita para el futuro. Tenemos mucho por vivir, Carolina, y me emociona que tantos de esos recuerdos todavía estén esperándonos.', 'adventure'],
    11 => ['Admiro tu fuerza', 'Admiro tu fuerza, Caro, pero no porque tengas que poder con todo ni porque nunca puedas sentirte cansada. La admiro porque, incluso en los días difíciles, sigues siendo tú: alguien con metas, sentimientos, sueños y un corazón enorme. Quiero que sepas que no tienes que esconderme tus momentos complicados para que yo te quiera. También quiero acompañarte cuando estés triste, escucharte sin apurarte y recordarte que pedir un abrazo o un ratito de apoyo no te hace menos fuerte. Me encanta celebrar tus alegrías y también estar cerca cuando necesitas compañía. Te admiro completa, no solo en tus días buenos.', 'graduation'],
    12 => ['Noche de juegos', 'Hoy te propongo una noche de juegos por videollamada, con una regla muy importante: si gano, voy a presumir un poquito; si ganas tú, seguramente voy a pedir revancha hasta conseguirla. Pero la verdad es que el resultado me importa mucho menos que compartir ese rato contigo. Me encanta la idea de reírnos, sorprendernos y convertir una noche cualquiera en una cita nuestra, aunque cada uno esté en su casa. Tú eliges el juego y yo pongo las ganas de verte y escucharte. Gracias por hacer que hasta una pantalla pueda convertirse en un lugar donde nos encontramos. Ya estoy preparado para perder con dignidad... o intentarlo.', 'video'],
    13 => ['Te elegiría de nuevo', 'Si pudiera volver al Encuentro Nacional MJS sabiendo todo lo que sé ahora, volvería feliz. Iría con la ilusión de encontrarte, de compartir otra vez esos días y de descubrir de nuevo la persona maravillosa que eres. No puedo cambiar el pasado ni regresar a ese momento, pero sí puedo agradecerlo y seguir eligiéndote en el presente, con todo lo que somos y con la distancia que estamos aprendiendo a llevar. Me gusta nuestra historia porque empezó de una forma inesperada y hoy tiene sueños, conversaciones y cariño que seguimos construyendo. Si la vida me diera otra oportunidad de cruzarme contigo, volvería a buscarte entre la gente.', 'mjs'],
    14 => ['Un audio para guardar', 'Tu voz tiene una forma especial de hacerme sentir cerca de ti. A veces, cuando te extraño, me gustaría poder escucharla un ratito y recordar que, aunque no estemos en el mismo lugar, seguimos compartiendo nuestros días. Si te nace, mándame una nota de voz contándome algo pequeño: qué te hizo sonreír, qué te sorprendió o simplemente cómo te sientes hoy. No tiene que ser nada preparado; me gusta escucharte tal como eres. Voy a guardar ese audio con cariño para volver a él cuando quiera sentirte un poquito más cerca. Gracias por confiarme tus palabras y dejarme acompañarte, incluso desde lejos.', 'music'],
    15 => ['Baile a distancia', 'Elige una canción y bailemos por videollamada, aunque cada uno esté en un lugar distinto y aunque ninguno sepa exactamente qué hacer con los pies. Estoy seguro de que nos vamos a reír, y esa es una de mis cosas favoritas: poder compartir contigo sin tener que hacerlo todo perfecto. Algún día quiero bailar contigo estando a tu lado, pero mientras llega ese momento también podemos inventar nuestras propias formas de celebrar. Si nos equivocamos con el ritmo, no importa; lo bonito será tener una historia más que contar. Para mí, cualquier canción puede convertirse en nuestra canción cuando la compartimos con cariño.', 'music'],
    16 => ['Tu superpoder', 'Tienes un superpoder que quizá no notas: haces que mi día cambie con una conversación, una ocurrencia tuya o simplemente con saber que estás ahí. Me encantan tus momentos de locura, esa manera tan especial que tienes de ser tú y la alegría que puedes traer incluso cuando estamos lejos. No quiero que sientas que tienes que estar feliz todo el tiempo para alegrarme; también quiero conocerte y quererte en los días tranquilos, raros o difíciles. Pero hoy sí quiero agradecerte por tantas sonrisas que me has regalado. Eres una persona única para mí, Carolina, y me siento afortunado de poder llamarte mi amor.', 'love'],
    17 => ['Un plan juntos', 'Guarda este deseo como una pequeña promesa para cuando terminemos el bachillerato: quiero una salida contigo sin prisas, sin tener que despedirnos demasiado pronto y sin una pantalla entre los dos. Podemos elegir el plan sobre la marcha; quizá caminar, compartir algo rico o simplemente conversar mientras disfrutamos de estar cerca. No se trata de hacer algo extraordinario, sino de poder vivir contigo esos momentos simples que ahora imaginamos. Yo voy a recordar esta ilusión cada vez que la espera se haga larga. Tenemos mucho por aprender y conseguir, y me emociona pensar que entre nuestros próximos logros también estarán los recuerdos que construiremos juntos.', 'adventure'],
    18 => ['Nuestra lista', 'Quiero que hagamos una lista de todas esas cosas pequeñas que nos gustaría compartir cuando la distancia nos dé un respiro: una tarde de películas, probar algo nuevo, caminar juntos, conversar hasta tarde o encontrar nuestro rincón favorito. No importa si la lista queda llena de planes sencillos; justamente esos son los que más ilusión me hacen. Cada idea será una forma de mirar hacia adelante y recordar que todavía tenemos muchas primeras veces por vivir. Añade las tuyas sin preocuparte de si son grandes o pequeñas. A mí me basta con que aparezcas en el plan. Ojalá un día vayamos tachándolas una por una, juntitos y sin prisa.', 'adventure'],
    19 => ['Lo más bonito de ti', 'Me encanta tu sonrisa, pero lo que más admiro es todo lo que hay detrás de ella: tu corazón, tus metas, tu manera de querer y la persona en la que te estás convirtiendo. Amo tus alegrías y tus ocurrencias, pero también quiero acompañarte cuando no tengas ganas de sonreír. No tienes que demostrarme nada para merecer mi cariño. Quiero que puedas ser tú conmigo, con tus sueños, tus dudas, tus días buenos y tus días pesados. Para mí eres muchísimo más que una sonrisa bonita: eres Carolina, la chica que llegó a mi vida y que quiero seguir conociendo con paciencia, ternura y muchísimo amor.', 'love'],
    20 => ['Un ratito solo nuestro', 'Hoy quiero pedirte un ratito solo para nosotros, aunque sea por llamada y aunque no tengamos un plan especial. Me gustaría escucharte con calma, saber cómo está tu corazón y contarte también cómo me siento yo. A veces la vida se llena de tareas y pendientes, pero tú eres importante para mí y quiero que nuestro cariño tenga espacios donde podamos cuidarlo. No hace falta decir algo perfecto ni tener una conversación profunda todo el tiempo; incluso compartir silencios puede sentirse bonito cuando sabemos que estamos presentes. Gracias por abrirme un lugar en tus días. Yo quiero seguir haciendo lo mismo contigo, con atención y con todo mi cariño.', 'video'],
    21 => ['Nuestro primer mes', '¡Feliz primer mes, mi Carolina! El 21 de noviembre empezó nuestra historia y hoy, 21 de diciembre, celebramos nuestro primer mes juntos. Puede parecer poco tiempo en el calendario, pero para mí está lleno de significado: cada conversación, cada risa, cada momento en que te extrañé y cada vez que confirmé lo mucho que me importas. Esto apenas comienza y no necesito que todo sea perfecto para sentirme agradecido. Quiero seguir conociéndote, apoyarte en tus metas y construir contigo una relación llena de respeto, confianza y ternura. Gracias por este primer mes y por dejarme ser parte de tu vida. Te quiero muchísimo, mi Caro. Que sea el primero de muchos ♡', 'anniversary'],
    22 => ['El rayo de luz', 'Llegaste a mi vida en uno de los momentos más feos que me había tocado vivir y fuiste como un rayo de luz que vino a alumbrarla. Nunca me canso de decirte que, durante el Encuentro Nacional MJS, yo quería pasar el tiempo contigo, solo contigo. No sabía entonces todo lo que significarías para mí, pero hoy agradezco a Dios por haber cruzado nuestros caminos. Amo tus momentos de locura, tus metas, tus alegrías y también quiero estar contigo cuando estés mal. No espero que tengas que salvarme ni ser luz todos los días; solo quiero que sepas cuánto significó tu llegada y cuánto amo a la persona real que eres.', 'mjs'],
    23 => ['La víspera', 'Mañana llega nuestra primera Navidad juntos, y me emociona pensar en todo lo que significa esa frase. No importa si compartimos cada momento en persona o si parte de la celebración ocurre a través de una llamada: este año ya tiene algo diferente porque estás en mi vida. Quiero que hoy disfrutes la ilusión de la víspera, descanses y recuerdes que hay alguien pensando en ti con muchísimo cariño. Ojalá mañana podamos regalarnos tiempo, palabras bonitas y una sonrisa que se quede guardada. Esta Navidad no tiene que ser perfecta para ser importante; me basta con compartirla contigo y agradecer por nuestra historia.', 'christmas'],
    24 => ['Nuestra primera Navidad', 'Carolina, llegó nuestra primera Navidad juntos. Quiero que sepas cuánto me alegra poder compartir esta fecha contigo, después de tantos días queriéndonos desde lejos y esperando los momentos en que podemos hablar. Para mí, el mejor regalo no está envuelto ni debajo de un árbol: es tenerte en mi vida, conocer tu corazón y poder decirte cuánto te quiero. Deseo que hoy tengas paz, alegría y gente que te haga sentir querida. Y ojalá encontremos un ratito para celebrar a nuestra manera, aunque sea con una llamada. Feliz Navidad, mi amor. Voy a guardar esta primera como un recuerdo muy especial y a soñar con todas las que todavía nos esperan.', 'christmas'],
    25 => ['Un recuerdo para siempre', 'Quiero que guardemos un recuerdo de esta primera Navidad juntos, aunque sea una foto de una videollamada, una captura de nuestras sonrisas o una imagen de algo que compartimos hoy. No tiene que verse perfecta; su valor estará en lo que significa para nosotros. Algún día podremos volver a mirarla y recordar cuánto deseábamos tener más tiempo juntos y cuánto cariño ya había entre los dos. Me hace ilusión imaginar que con los años vamos a tener muchas fotos, historias y anécdotas nuevas. Esta será una de las primeras páginas de ese álbum. Gracias por compartir conmigo una fecha que voy a recordar con muchísimo amor.', 'memory'],
    26 => ['Lo estás logrando', 'Estamos cerca de terminar el bachillerato, y sé que llegar hasta aquí requiere mucho esfuerzo. Quiero recordarte que cada tarea, cada día de estudio y cada obstáculo que has atravesado hablan de tu constancia. No tienes que correr ni compararte con nadie: avanza a tu ritmo y reconoce todo lo que ya has conseguido. Yo voy a celebrar contigo cada paso, incluso los que parezcan pequeños, porque sé cuánto significan. Después de esta etapa vendrán cambios y nuevos retos, pero no tienes que resolverlos todos hoy. Confío en ti, en tus capacidades y en todo lo bonito que todavía puedes alcanzar. Estoy muy orgulloso de ti, Carolina.', 'graduation'],
    27 => ['Nuestra próxima aventura', 'Quiero que un día elijamos una aventura juntos, de esas que luego contamos una y otra vez porque algo nos hizo reír o porque descubrimos un lugar que no conocíamos. Puede ser un paseo, una tarde de películas, probar algo distinto o simplemente salir a caminar sin un destino fijo. No importa cuál sea el plan; mi parte favorita será compartirlo contigo y descubrir cómo se siente tenerte cerca durante todo el día. Mientras esperamos, podemos ir soñándolo y sumando ideas. La distancia no decide todos nuestros recuerdos: también podemos planear los que vienen. Y cuando llegue el momento, quiero disfrutar cada instante contigo, sin apuro y con el corazón lleno.', 'adventure'],
    28 => ['Lo que viene', 'No sé exactamente cómo será nuestra vida después del bachillerato, y está bien no tener todas las respuestas todavía. Lo que sí sé es que quiero seguir construyendo algo bonito contigo, paso a paso, con paciencia y con mucho respeto por los sueños de los dos. Quiero acompañarte mientras descubres lo que te hace feliz, celebrar tus logros y escucharte cuando necesites hablar. No te prometo que todo será fácil, pero sí puedo decirte que valoro muchísimo lo que compartimos y que deseo cuidarlo. El futuro no necesita estar escrito para ilusionarme: me basta con pensar que todavía nos esperan conversaciones, aprendizajes y momentos que podremos llamar nuestros.', 'adventure'],
    29 => ['Que empiece nuestra tradición', 'Esta es nuestra primera Navidad juntos y me encantaría que algún detalle de este diciembre se convierta en una tradición para nosotros. Puede ser elegir una canción, escribirnos una carta, ver una película o guardar una foto de cada año. No importa cuál sea la costumbre; quiero que sea algo que nos recuerde cómo empezó todo y cuánto cariño pusimos en estos primeros momentos. Ojalá podamos celebrar muchas Navidades más, cada una distinta y llena de nuevas historias. No sé qué regalos traerán los años, pero sí sé que me hace ilusión imaginarte en ellos. Gracias por hacer que esta primera Navidad tenga un significado tan especial para mí.', 'christmas'],
    30 => ['Mi persona favorita', 'Carolina, gracias por ser una persona tan importante para mí. Te extraño cuando quisiera tenerte cerca, te admiro cuando te veo luchar por tus metas y te quiero incluso en los ratos en que no encontramos las palabras perfectas. No tienes que hacer nada extraordinario para merecer este cariño; me gusta que seas tú, con tus locuras, tus sueños, tus alegrías y todo lo que te hace única. La distancia a veces pesa, pero también me recuerda cuánto deseo compartir más momentos contigo. Gracias por hacer que esperar tenga sentido y por llenar mi vida de una luz que no quiero dejar de cuidar. Eres mi persona favorita, mi Caro.', 'distance'],
    31 => ['La última ventanita', 'Llegamos a la última ventanita de este calendario, pero no a la última página de nuestra historia. Este diciembre quise dejarte 31 recordatorios de algo que quizá ya sabes: te quiero muchísimo y me siento afortunado de tenerte en mi vida. Gracias por aparecer en un momento tan difícil, por ser ese rayo de luz, por compartir conmigo tus metas y tus alegrías, y por permitirme acompañarte también en los días complicados. El 21 de noviembre empezó lo nuestro y el 21 de diciembre celebramos nuestro primer mes; guardo ambas fechas con todo mi cariño. Deseo seguir eligiéndote, creciendo contigo y construyendo recuerdos por muchos años. Que esta primera Navidad sea el comienzo de muchas más, mi Carolina. Le doy gracias a Dios por haberte puesto en mi camino y quiero estar a tu lado toda la vida ♡', 'christmas'],
];

$dailySongs = [
    1 => ['title' => 'Vivir Mi Vida', 'artist' => 'Marc Anthony'],
    2 => ['title' => 'Tacones Rojos', 'artist' => 'Sebastián Yatra'],
    3 => ['title' => 'La Bicicleta', 'artist' => 'Carlos Vives & Shakira'],
    4 => ['title' => 'Todo de Ti', 'artist' => 'Rauw Alejandro'],
    5 => ['title' => 'Color Esperanza', 'artist' => 'Diego Torres'],
    6 => ['title' => 'Bajo el mismo sol', 'artist' => 'Álvaro Soler'],
    7 => ['title' => 'La Vida Es un Carnaval', 'artist' => 'Celia Cruz'],
    8 => ['title' => 'Soy Yo', 'artist' => 'Bomba Estéreo'],
    9 => ['title' => 'Robarte un Beso', 'artist' => 'Carlos Vives & Sebastián Yatra'],
    10 => ['title' => 'La Gozadera', 'artist' => 'Gente de Zona & Marc Anthony'],
    11 => ['title' => 'Sofía', 'artist' => 'Álvaro Soler'],
    12 => ['title' => 'Bachata Rosa', 'artist' => 'Juan Luis Guerra'],
    13 => ['title' => 'Mi Persona Favorita', 'artist' => 'Alejandro Sanz & Camila Cabello'],
    14 => ['title' => 'Vuela, Vuela', 'artist' => 'Magneto'],
    15 => ['title' => 'Vida de Rico', 'artist' => 'Camilo'],
    16 => ['title' => 'A Dios le Pido', 'artist' => 'Juanes'],
    17 => ['title' => 'Danza Kuduro', 'artist' => 'Don Omar & Lucenzo'],
    18 => ['title' => 'La Cintura', 'artist' => 'Álvaro Soler'],
    19 => ['title' => 'Caraluna', 'artist' => 'Bacilos'],
    20 => ['title' => 'Día de Enero', 'artist' => 'Shakira'],
    21 => ['title' => 'Cuando Me Enamoro', 'artist' => 'Enrique Iglesias & Juan Luis Guerra'],
    22 => ['title' => 'A Dónde Vamos', 'artist' => 'Morat'],
    23 => ['title' => 'Good Time', 'artist' => 'Owl City & Carly Rae Jepsen'],
    24 => ['title' => 'Bailando', 'artist' => 'Enrique Iglesias, Descemer Bueno & Gente de Zona'],
    25 => ['title' => 'Count on Me', 'artist' => 'Bruno Mars'],
    26 => ['title' => "I'm Yours", 'artist' => 'Jason Mraz'],
    27 => ['title' => 'Best Day of My Life', 'artist' => 'American Authors'],
    28 => ['title' => "Can't Stop the Feeling!", 'artist' => 'Justin Timberlake'],
    29 => ['title' => 'Happy', 'artist' => 'Pharrell Williams'],
    30 => ['title' => 'Perfect', 'artist' => 'Ed Sheeran'],
    31 => ['title' => 'On Top of the World', 'artist' => 'Imagine Dragons'],
];

$dailyHomepageCopy = [
    1 => ['description' => 'Preparé 31 sorpresas para acompañarte este diciembre y recordarte que te quiero, incluso cuando nos separan kilómetros.', 'love_note' => 'Dios te puso en mi camino y esta primera Navidad contigo ya es uno de mis regalos favoritos.', 'whisper' => 'Mi regalo favorito no está bajo el árbol: eres tú, Carolina. ♡'],
    2 => ['description' => 'Todo empezó en el Encuentro MJS; hoy quiero llenar diciembre de palabras y detalles que te hagan sentir cerquita.', 'love_note' => 'Agradezco aquel encuentro que hizo que nuestros caminos se cruzaran y me regaló la suerte de conocerte.', 'whisper' => 'Desde aquel encuentro, mi historia favorita tiene tu nombre. ♡'],
    3 => ['description' => 'Estas ventanitas guardan canciones, recuerdos y motivos para sonreír mientras esperamos nuestro próximo abrazo.', 'love_note' => 'Ojalá cada canción bonita te recuerde que hay alguien lejos que piensa muchísimo en ti.', 'whisper' => 'Tú eres mi melodía favorita, incluso en los días silenciosos. ♡'],
    4 => ['description' => 'Aunque la cita sea por pantalla, preparé un día para compartir contigo un ratito especial y lleno de cariño.', 'love_note' => 'No necesito un plan perfecto: poder escucharte ya convierte cualquier momento en una cita bonita.', 'whisper' => 'La distancia no apaga las ganas de verte. ♡'],
    5 => ['description' => 'Cada día de este calendario es otra forma de decirte que admiro tu esfuerzo y sueño con lo que viene.', 'love_note' => 'Creo en ti, en tus metas y en toda la fuerza que llevas dentro, Carolina.', 'whisper' => 'Un día menos de espera y un motivo más para admirarte. ♡'],
    6 => ['description' => 'Para esta Navidad reuní 31 mensajes que celebran tus sueños, tu corazón y la persona increíble que eres.', 'love_note' => 'Estoy orgulloso de cada paso que das, incluso de esos pequeños que solo tú sabes cuánto costaron.', 'whisper' => 'Sigue brillando, mi amor; yo siempre estaré alentándote. ♡'],
    7 => ['description' => 'Hay recuerdos que abrigan como una manta; el mío más querido de aquel encuentro empieza contigo.', 'love_note' => 'De todos los lugares donde podía estar, me alegra que la vida me llevara hasta donde estabas tú.', 'whisper' => 'El MJS me dejó un recuerdo precioso: haberte encontrado. ♡'],
    8 => ['description' => 'Los kilómetros no pueden impedir que diciembre te traiga una nota mía y un abrazo imaginado cada día.', 'love_note' => 'Si hoy pudiera elegir un lugar, elegiría estar a tu lado para darte un abrazo largo.', 'whisper' => 'Lejos en el mapa, cerquita de mi corazón. ♡'],
    9 => ['description' => 'Guardo con cariño una pequeña foto del comienzo de nuestra historia y muchos sueños para las que todavía nos tomaremos.', 'love_note' => 'Nuestra foto me recuerda que un momento sencillo puede convertirse en algo que uno atesora toda la vida.', 'whisper' => 'Un recuerdo del MJS, y un montón de historias por vivir. ♡'],
    10 => ['description' => 'Cada sorpresa es una invitación a imaginar los paseos, las risas y los lugares que descubriremos juntos.', 'love_note' => 'No importa el destino; cualquier camino se vuelve especial si algún día puedo recorrerlo contigo.', 'whisper' => 'Mi próximo lugar favorito será donde estés tú. ♡'],
    11 => ['description' => 'Este calendario también quiere recordarte que puedes contar conmigo en tus días alegres y en los más pesados.', 'love_note' => 'Te quiero completa: con tus fuerzas, tus dudas, tus sueños y todo lo que te hace ser tú.', 'whisper' => 'No tienes que poder con todo para que te admire. ♡'],
    12 => ['description' => 'Hoy la página guarda un guiño para nuestras llamadas, los juegos compartidos y las risas que nos acercan.', 'love_note' => 'Hasta una pantalla se siente como un lugar bonito cuando al otro lado estás tú.', 'whisper' => 'Prometo revancha, pero sobre todo otro rato contigo. ♡'],
    13 => ['description' => 'Si pudiera volver al día en que nos conocimos, volvería a buscarte entre todas las personas.', 'love_note' => 'Te elegiría otra vez, en aquel encuentro y en cada nuevo día que la vida nos regale.', 'whisper' => 'Entre tantos caminos, me alegra que encontráramos el nuestro. ♡'],
    14 => ['description' => 'Dejé estas palabras para que sientas compañía mientras seguimos compartiendo nuestros días desde lejos.', 'love_note' => 'Tu voz tiene esa forma especial de hacer que la distancia parezca un poquito más pequeña.', 'whisper' => 'Ojalá pudiera guardar cada audio tuyo junto a mi corazón. ♡'],
    15 => ['description' => 'Diciembre también es para inventarnos una cita, elegir una canción y bailar aunque cada uno esté en su casa.', 'love_note' => 'Quiero reírme contigo, incluso si nos equivocamos con cada paso del baile.', 'whisper' => 'Nuestro ritmo perfecto es compartir el mismo momento. ♡'],
    16 => ['description' => 'Cada día hay una nueva frase para celebrar tu alegría, tus ocurrencias y ese modo tan tuyo de iluminarme.', 'love_note' => 'Tus locuras me hacen sonreír, y tu forma de ser hace que te quiera todavía más.', 'whisper' => 'Tienes el talento de volver bonito un día cualquiera. ♡'],
    17 => ['description' => 'Estas sorpresas guardan también planes sencillos para cuando podamos compartir más tiempo sin una pantalla.', 'love_note' => 'Sueño con una salida sin prisas, pero hoy me basta con saber que estamos construyendo algo bonito.', 'whisper' => 'Un plan contigo siempre será mi plan favorito. ♡'],
    18 => ['description' => 'Cada día podemos sumar una idea a esa lista de primeras veces y pequeños planes que todavía nos esperan.', 'love_note' => 'Quiero descubrir contigo lugares nuevos y también aprender a disfrutar cada instante sencillo.', 'whisper' => 'Mis planes favoritos siempre tienen un espacio para ti. ♡'],
    19 => ['description' => 'Preparé estas palabras para recordarte que admiro tu corazón y no solo tus sonrisas.', 'love_note' => 'Amo tus alegrías y también quiero acompañarte cuando necesites que alguien te escuche.', 'whisper' => 'No tienes que fingir conmigo: te quiero tal como eres. ♡'],
    20 => ['description' => 'Esta página es una pausa pequeña para que recuerdes que siempre quiero hacerte un espacio en mis días.', 'love_note' => 'Me gusta escucharte con calma y conocer todo eso que hace que tu mundo sea tan especial.', 'whisper' => 'Hoy y siempre, quiero estar presente para ti. ♡'],
    21 => ['description' => 'Hoy estas palabras celebran nuestro primer mes y todo el cariño que hemos ido construyendo desde noviembre.', 'love_note' => 'Feliz primer mes, mi Caro; gracias por hacer tan bonito este comienzo de nuestra historia.', 'whisper' => 'Un mes contigo, y tantas ganas de seguir eligiéndote. ♡'],
    22 => ['description' => 'A veces una persona llega y cambia la luz de los días; tú hiciste eso por mí cuando más lo necesitaba.', 'love_note' => 'Fuiste un rayo de luz en un momento difícil, y doy gracias a Dios por tenerte en mi vida.', 'whisper' => 'Nunca voy a dejar de agradecer que nuestros caminos se cruzaran. ♡'],
    23 => ['description' => 'La víspera de nuestra primera Navidad juntos merece una nota llena de ilusión, ternura y esperanza.', 'love_note' => 'Esta noche pienso en ti y en lo afortunado que soy de poder compartir contigo estas fechas.', 'whisper' => 'Mañana será Navidad, pero mi regalo ya eres tú. ♡'],
    24 => ['description' => 'Hoy celebramos nuestra primera Navidad; ojalá estas palabras te acompañen como un abrazo mío.', 'love_note' => 'Feliz Navidad, Carolina; compartir esta fecha contigo hace que todo diciembre sea más especial.', 'whisper' => 'Mi deseo navideño es seguir creando recuerdos contigo. ♡'],
    25 => ['description' => 'Los mejores regalos son los momentos que guardamos; hoy quiero sumar otro recuerdo a nuestra historia.', 'love_note' => 'Algún día miraremos atrás y sonreiremos al recordar todo lo que esperamos para estar más cerca.', 'whisper' => 'Que esta sea la primera de muchas Navidades nuestras. ♡'],
    26 => ['description' => 'Cada día trae una palabra de ánimo para tus metas y un recordatorio de cuánto confío en ti.', 'love_note' => 'Admiro tu esfuerzo con el bachillerato y sé que puedes sentirte orgullosa de lo que estás logrando.', 'whisper' => 'Paso a paso, estás acercándote a todo lo que sueñas. ♡'],
    27 => ['description' => 'Todavía nos esperan paseos, películas y aventuras que hoy podemos imaginar y algún día vivir.', 'love_note' => 'Me emociona pensar en todas las historias que aún nos faltan por compartir.', 'whisper' => 'La próxima aventura será mejor porque iremos juntos. ♡'],
    28 => ['description' => 'No sabemos exactamente qué traerá el futuro, pero sí podemos cuidar con cariño lo que ya tenemos.', 'love_note' => 'Quiero apoyarte en tus sueños y seguir aprendiendo a construir algo bonito contigo.', 'whisper' => 'Mi parte favorita del futuro es que todavía nos quedan recuerdos. ♡'],
    29 => ['description' => 'Esta primera Navidad puede ser el inicio de pequeñas tradiciones que solo tengan sentido para nosotros.', 'love_note' => 'Ojalá cada diciembre encontremos nuevas razones para celebrar todo lo que compartimos.', 'whisper' => 'Que nuestra historia tenga muchas Navidades por delante. ♡'],
    30 => ['description' => 'Casi termina diciembre, pero no mis ganas de recordarte lo muchísimo que significas para mí.', 'love_note' => 'Gracias por ser mi persona favorita y hacer que incluso la distancia valga la pena.', 'whisper' => 'Te extraño, te admiro y te quiero con todo mi corazón. ♡'],
    31 => ['description' => 'La última fecha del calendario cierra diciembre, pero deja abierta una historia que quiero seguir escribiendo contigo.', 'love_note' => 'Gracias por este mes, por esta primera Navidad y por dejarme soñar con una vida a tu lado.', 'whisper' => 'La última ventanita, pero jamás la última página de lo nuestro. ♡'],
];

$finalLetter = [
    'title' => 'Cuando me extrañes',
    'message' => 'Carolina, si estás leyendo esto, quizá hoy me extrañes un poquito. Apareciste en uno de los momentos más difíciles de mi vida y fuiste como un rayo de luz que llegó a iluminarla. En el Encuentro Nacional MJS no me cansaba de decir que quería pasar ese tiempo contigo, solo contigo. Amo tus momentos de locura, tus metas, tus alegrías y también quiero acompañarte cuando estés mal. Amo todo de ti. El 21 de noviembre empezó nuestra historia y el 21 de diciembre celebramos nuestro primer mes; esto es solo el comienzo. Le doy gracias a Dios por haberte puesto en mi camino. Quiero estar a tu lado toda la vida. Con todo mi amor ♡',
    'image' => 'art/illustrations/distance.svg',
];

$staticSurprises = null;
$staticReminderSchedule = [];
if ($staticExport) {
    $staticSurprises = $surprises;
    $privatePhoto = require __DIR__ . '/art/private/mjs-memory.php';
    if (!is_string($privatePhoto) || strncmp($privatePhoto, 'data:image/jpeg;base64,', 23) !== 0) {
        throw new RuntimeException('La foto privada no tiene el formato JPEG esperado para exportarla.');
    }

    foreach ($staticSurprises as &$surprise) {
        if ($surprise[2] === 'private-photo') {
            $surprise[2] = $privatePhoto;
        }
    }
    unset($surprise);

    foreach (array_keys($surprises) as $day) {
        $unlockAt = new DateTimeImmutable(sprintf('%04d-12-%02d 00:00:00', CALENDAR_YEAR, $day));
        $staticReminderSchedule[] = [
            'day' => $day,
            'at' => $unlockAt->getTimestamp() * 1000,
        ];
    }
}

session_set_cookie_params([
    'lifetime' => 60 * 60 * 24 * 40,
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
ini_set('session.gc_maxlifetime', (string) (60 * 60 * 24 * 40));
session_start();
header('Cache-Control: private, no-store');

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (!isset($_SESSION['opened_days']) || !is_array($_SESSION['opened_days'])) {
    $_SESSION['opened_days'] = [];
}

$serverNow = new DateTimeImmutable('now');
$serverTimeMs = (int) $serverNow->format('U') * 1000 + (int) substr($serverNow->format('u'), 0, 3);
$today = $serverNow->setTime(0, 0);
$calendarStart = new DateTimeImmutable(sprintf('%04d-12-01', CALENDAR_YEAR));
$calendarEnd = new DateTimeImmutable(sprintf('%04d-12-31', CALENDAR_YEAR));
$todayDay = $today->format('Y-m') === CALENDAR_YEAR . '-12' ? (int) $today->format('j') : null;
$calendarThemeDay = $today < $calendarStart ? 1 : ($today > $calendarEnd ? 31 : (int) $today->format('j'));
$calendarHue = (350 + (($calendarThemeDay - 1) * 11)) % 360;
$calendarLayout = ($calendarThemeDay - 1) % 4;
$todayHomepageCopy = $dailyHomepageCopy[$calendarThemeDay];
$now = $serverNow;
$reminderSchedule = [];
foreach (array_keys($surprises) as $day) {
    $unlockAt = new DateTimeImmutable(sprintf('%04d-12-%02d 00:00:00', CALENDAR_YEAR, $day));
    if ($unlockAt > $now) {
        $reminderSchedule[] = [
            'day' => $day,
            'at' => $unlockAt->getTimestamp() * 1000,
        ];
    }
}
$csrfToken = $_SESSION['csrf_token'];
$openedDays = array_values(array_map('intval', $_SESSION['opened_days']));
$firstMonthDate = new DateTimeImmutable(sprintf('%04d-12-21', CALENDAR_YEAR));
$daysUntilFirstMonth = (int) $today->diff($firstMonthDate)->format('%r%a');
if ($daysUntilFirstMonth > 0) {
    $firstMonthMessage = 'Faltan ' . $daysUntilFirstMonth . ($daysUntilFirstMonth === 1 ? ' día' : ' días') . ' para celebrar nuestro primer mes.';
} elseif ($daysUntilFirstMonth === 0) {
    $firstMonthMessage = 'Hoy cumplimos nuestro primer mes juntos, Carolina. ♡';
} else {
    $firstMonthMessage = 'Nuestro primer mes ya es un recuerdo bonito. ¡Que vengan muchos más, Caro!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    $input = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($input) || !isset($input['csrf']) ||
        !is_string($input['csrf']) || !hash_equals($csrfToken, $input['csrf'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No se pudo validar la solicitud. Recarga la página e inténtalo de nuevo.']);
        exit;
    }

    if (($input['server_clock'] ?? false) === true) {
        session_write_close();
        echo json_encode([
            'success' => true,
            'server_time_ms' => $serverTimeMs,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if (($input['daily_copy'] ?? false) === true) {
        session_write_close();
        echo json_encode([
            'success' => true,
            'copy' => $todayHomepageCopy,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if (($input['letter'] ?? false) === true) {
        $openedDayCount = count(array_unique(array_map('intval', $_SESSION['opened_days'])));
        $letterDate = new DateTimeImmutable(sprintf('%04d-12-31', CALENDAR_YEAR));
        if ($today < $letterDate || $openedDayCount !== count($surprises)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'La carta se abrirá cuando hayan llegado y abierto todas las sorpresas.']);
            exit;
        }

        session_write_close();
        echo json_encode([
            'success' => true,
            'title' => $finalLetter['title'],
            'message' => $finalLetter['message'],
            'image' => $finalLetter['image'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    if (!isset($input['day'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Indica qué fecha quieres abrir.']);
        exit;
    }

    $day = filter_var($input['day'], FILTER_VALIDATE_INT);
    if ($day === false || !isset($surprises[$day])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Esa fecha no existe en el calendario.']);
        exit;
    }

    $unlockDate = new DateTimeImmutable(sprintf('%04d-12-%02d', CALENDAR_YEAR, $day));
    if ($today < $unlockDate) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Esta sorpresa aún está guardada. Vuelve cuando llegue su día ♡']);
        exit;
    }

    if (!in_array($day, $_SESSION['opened_days'], true)) {
        $_SESSION['opened_days'][] = $day;
    }
    $image = $surprises[$day][2] === 'private-photo'
        ? require __DIR__ . '/art/private/mjs-memory.php'
        : 'art/illustrations/' . $surprises[$day][2] . '.svg';
    $openedDayCount = count(array_unique(array_map('intval', $_SESSION['opened_days'])));
    $letterDate = new DateTimeImmutable(sprintf('%04d-12-31', CALENDAR_YEAR));
    $letterAvailable = $today >= $letterDate && $openedDayCount === count($surprises);
    session_write_close();

    echo json_encode([
        'success' => true,
        'day' => $day,
        'title' => $surprises[$day][0],
        'message' => $surprises[$day][1],
        'image' => $image,
        'song' => $dailySongs[$day],
        'opened' => $openedDayCount,
        'letterAvailable' => $letterAvailable,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$firstWeekday = (int) (new DateTimeImmutable(sprintf('%04d-12-01', CALENDAR_YEAR)))->format('N');
$letterDate = new DateTimeImmutable(sprintf('%04d-12-31', CALENDAR_YEAR));
$letterAvailable = $today >= $letterDate && count(array_unique($openedDays)) === count($surprises);
$monthName = 'diciembre';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#17251f">
    <meta name="description" content="31 pequeñas sorpresas para Carolina, desde el recuerdo de su encuentro MJS hasta su primera Navidad juntos.">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Para Carolina">
    <title>Para Carolina · Nuestra primera Navidad</title>
    <link rel="manifest" href="manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="app-icon.svg">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="snow" aria-hidden="true"></div>
    <main class="page">
        <div class="holiday-garland" aria-hidden="true">
            <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
        </div>
        <header class="topbar">
            <a class="wordmark" href="#" aria-label="Diciembre para ti">
                <span class="wordmark-icon" aria-hidden="true">♡</span>
                <span>HECHO PARA CAROLINA</span>
            </a>
            <div class="topbar-actions">
                <button class="music-toggle menu-toggle" id="menu-toggle" type="button" aria-label="Abrir el menú dedicado a Carolina" aria-haspopup="dialog" aria-controls="about-dialog" aria-expanded="false">
                    <span class="menu-icon" aria-hidden="true">☰</span>
                    <span class="menu-label">PARA TI</span>
                </button>
                <button class="music-toggle" id="music-toggle" type="button" aria-pressed="false" aria-label="Activar música ambiental">
                    <span class="music-note" aria-hidden="true">♫</span>
                    <span class="music-label">MÚSICA</span>
                </button>
                <button class="install-button" id="install-app" type="button" aria-label="Instalar el calendario como aplicación">
                    <span aria-hidden="true">↧</span>
                    <span class="install-label">INSTALAR APP</span>
                </button>
                <span class="topbar-note">UN DETALLE CADA DÍA <span aria-hidden="true">♡</span></span>
            </div>
        </header>

        <section class="layout" aria-labelledby="page-title">
            <div class="intro">
                <p class="eyebrow"><span class="eyebrow-line"></span> DESDE EL ENCUENTRO NACIONAL MJS</p>
                <h1 id="page-title">Carolina,<br>cada día<br>te siento <em>cerca.</em></h1>
                <p class="anime-caption"><span aria-hidden="true">✧</span> Una historia de invierno para dos <span aria-hidden="true">♡</span></p>
                <p class="description" id="daily-description"><?= e($todayHomepageCopy['description']) ?></p>
                <p class="holiday-whisper"><span class="holiday-mark" aria-hidden="true">✦</span> <span id="daily-whisper-text"><?= e($todayHomepageCopy['whisper']) ?></span></p>

                <div class="love-note">
                    <span class="note-heart" aria-hidden="true">♡</span>
                    <p id="daily-love-note"><?= e($todayHomepageCopy['love_note']) ?></p>
                </div>

                <div class="anniversary-card">
                    <div class="anniversary-date" aria-hidden="true">
                        <span>21</span>
                        <small>NOV → DIC</small>
                    </div>
                    <div class="anniversary-copy">
                        <span>UN MES DE NOSOTROS</span>
                        <p id="anniversary-countdown" data-target="<?= CALENDAR_YEAR ?>-12-21"><?= e($firstMonthMessage) ?></p>
                    </div>
                    <span class="anniversary-heart" aria-hidden="true">♡</span>
                </div>

                <div class="progress-card">
                    <div class="progress-copy">
                        <span class="progress-label">NUESTRA PRIMERA NAVIDAD</span>
                        <span class="progress-count" id="progress-count"><?= count($openedDays) ?> <span>/ 31</span></span>
                    </div>
                    <div class="progress-track" role="progressbar" aria-label="Sorpresas abiertas" aria-valuemin="0" aria-valuemax="31" aria-valuenow="<?= count($openedDays) ?>">
                        <span class="progress-fill" id="progress-fill" style="width: <?= count($openedDays) / 31 * 100 ?>%"></span>
                    </div>
                    <p id="progress-message"><?= count($openedDays) === 0 ? 'Un mes entero de pequeños momentos.' : 'Ya abriste ' . count($openedDays) . ' de nuestros 31 momentitos.' ?></p>
                </div>

                <p class="timezone-note">
                    <span aria-hidden="true">✦</span> Hora del calendario:
                    <time id="server-clock" datetime="<?= e($serverNow->format(DATE_ATOM)) ?>"><?= e($serverNow->format('H:i:s')) ?></time>
                    · se abren a medianoche de Ecuador según el reloj del teléfono.
                </p>
                <div class="reminder-card">
                    <span class="reminder-icon" aria-hidden="true">◷</span>
                    <div class="reminder-copy">
                        <button class="reminder-toggle" id="reminder-toggle" type="button" aria-pressed="false" <?= !$reminderSchedule ? 'disabled' : '' ?>>
                            Avisarme cuando se abra el siguiente día
                        </button>
                        <p id="reminder-status" role="status" aria-live="polite">
                            <?= $reminderSchedule ? 'Pulsa el botón y elige «Permitir». Si lo bloqueaste antes, ve al candado de la dirección → Notificaciones → Permitir y recarga. Deja esta página abierta hasta medianoche.' : 'Ya se abrieron todas las fechas del calendario.' ?>
                        </p>
                    </div>
                </div>

            </div>

            <section
                class="calendar-card"
                id="calendar-card"
                data-calendar-theme="<?= $calendarThemeDay ?>"
                data-calendar-layout="<?= $calendarLayout ?>"
                style="--calendar-hue: <?= $calendarHue ?>deg;"
                aria-label="Calendario de sorpresas de diciembre"
            >
                <div class="calendar-heading">
                    <div>
                        <p class="calendar-kicker">TU CALENDARIO DE SORPRESAS</p>
                        <h2><?= e($monthName) ?> <span><?= CALENDAR_YEAR ?></span></h2>
                    </div>
                    <span class="calendar-seal" aria-hidden="true">PARA<br>TI <span>♡</span></span>
                </div>

                <div class="weekday-row" aria-hidden="true">
                    <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>
                </div>
                <div class="calendar-grid" id="calendar-grid">
                    <?php for ($blank = 1; $blank < $firstWeekday; $blank++): ?>
                        <span class="calendar-blank" aria-hidden="true"></span>
                    <?php endfor; ?>
                    <?php foreach ($surprises as $day => $surprise):
                        $unlockDate = new DateTimeImmutable(sprintf('%04d-12-%02d', CALENDAR_YEAR, $day));
                        $isAvailable = $today >= $unlockDate;
                        $isOpened = in_array($day, $openedDays, true);
                        $isToday = $todayDay === $day;
                        $classes = ['day'];
                        if (!$isAvailable) $classes[] = 'is-locked';
                        if ($isOpened) $classes[] = 'is-opened';
                        if ($isToday) $classes[] = 'is-today';
                        $label = $isAvailable
                            ? 'Abrir sorpresa del ' . $day . ' de diciembre'
                            : 'Día ' . $day . ' de diciembre, todavía no disponible. Pulsa para ver un mensaje.';
                    ?>
                        <button
                            class="<?= e(implode(' ', $classes)) ?>"
                            type="button"
                            data-day="<?= $day ?>"
                            data-available="<?= $isAvailable ? 'true' : 'false' ?>"
                            aria-label="<?= e($label) ?>"
                            <?= $isToday ? 'aria-current="date"' : '' ?>
                        >
                            <span class="day-number"><?= $day ?></span>
                            <span class="day-mark" aria-hidden="true"><?= $isOpened ? '✓' : ($isAvailable ? '✳' : '·') ?></span>
                            <?php if ($isToday): ?><span class="today-tag">HOY</span><?php endif; ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="calendar-footer">
                    <span><i class="legend-dot legend-locked"></i> Aún no</span>
                    <span><i class="legend-dot legend-ready"></i> Ya puedes abrir</span>
                    <span><i class="legend-dot legend-today"></i> Hoy</span>
                </div>
            </section>
        </section>

        <section class="extra-letter" id="letter-card" aria-labelledby="letter-heading">
            <div class="letter-seal" aria-hidden="true">✉</div>
            <div class="letter-copy">
                <p>UN ÚLTIMO REGALO</p>
                <h2 id="letter-heading">Una carta para cuando me extrañes</h2>
                <span>Un sobre guardado para el final de nuestro calendario.</span>
            </div>
            <button class="letter-button" id="letter-trigger" type="button" <?= !$letterAvailable ? 'disabled' : '' ?>>
                <?= $letterAvailable ? 'Abrir mi carta' : 'Se abre al final' ?>
                <span aria-hidden="true">♡</span>
            </button>
        </section>

        <footer class="page-footer">
            <span>MI PRIMERA NAVIDAD CONTIGO</span>
            <span class="footer-heart" aria-hidden="true">♥</span>
            <span>Y QUE VENGAN MUCHAS MÁS</span>
        </footer>
    </main>

    <dialog class="surprise-dialog" id="surprise-dialog" aria-labelledby="surprise-title">
        <div class="modal-ornament" aria-hidden="true">✳</div>
        <div class="modal-image-frame" id="modal-image-frame" hidden>
            <img class="modal-image" id="surprise-image" alt="" decoding="async">
        </div>
        <p class="modal-kicker" id="surprise-date">UNA SORPRESA PARA TI</p>
        <h2 id="surprise-title" tabindex="-1"></h2>
        <p class="modal-message" id="surprise-message"></p>
        <section class="modal-song" id="modal-song" aria-labelledby="modal-song-title" hidden>
            <p class="modal-song-kicker">UNA CANCIÓN PARA ACOMPAÑARTE</p>
            <h3 id="modal-song-title"></h3>
            <p class="modal-song-artist" id="modal-song-artist"></p>
            <a class="modal-song-link" id="modal-song-link" href="#" target="_blank" rel="noopener noreferrer"></a>
        </section>
        <button class="modal-close" id="modal-close" type="button">Guardar este momento <span aria-hidden="true">♡</span></button>
    </dialog>

    <dialog class="about-dialog" id="about-dialog" aria-labelledby="about-title">
        <header class="about-heading">
            <p>UN PEQUEÑO UNIVERSO HECHO SOLO PARA TI ♡</p>
            <h2 id="about-title" tabindex="-1">Todo lo que preparé para ti</h2>
            <p>Carolina, cada detalle de esta página está pensado para acompañarte durante diciembre y recordarte cuánto te quiero.</p>
        </header>
        <div class="about-features">
            <section class="about-feature">
                <span aria-hidden="true">31</span>
                <div>
                    <h3>31 días, 31 sorpresas</h3>
                    <p>Cada fecha guarda un mensaje y una ilustración. Se habilita a medianoche de Ecuador según el reloj del teléfono. Esta página estática contiene los mensajes y la foto; alguien que revise el código puede verlos antes. La barra de progreso se guarda en este dispositivo.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">✧</span>
                <div>
                    <h3>Un calendario distinto cada día</h3>
                    <p>Los colores y el estilo de las ventanitas cambian cada día, igual que los pequeños detalles de invierno que decoran la página.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">♡</span>
                <div>
                    <h3>Nuestra historia en palabras</h3>
                    <p>Encontrarás cartas largas inspiradas en el Encuentro MJS, la distancia, tus metas, tus alegrías y todo lo que admiro de ti. También hay una foto de aquel encuentro incluida en esta página pública.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">21</span>
                <div>
                    <h3>Un mes de nosotros</h3>
                    <p>La cuenta especial nos acompaña hasta el 21 de diciembre, cuando celebramos nuestro primer mes juntos.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">♫</span>
                <div>
                    <h3>Música y un poquito de magia</h3>
                    <p>Cada fecha guarda una canción distinta para escuchar al abrir su sorpresa. El 21 de diciembre encontrarás «Cuando Me Enamoro» para celebrar nuestro primer mes. Afuera caen copos, corazones, destellos y pétalos con un toque anime.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">◷</span>
                <div>
                    <h3>Un recordatorio a medianoche</h3>
                    <p>En la web, el navegador puede avisarte si dejas la página abierta. En la app puedes programar avisos locales para las fechas futuras; llegarán aunque la cierres.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">↧</span>
                <div>
                    <h3>También puedes instalarla</h3>
                    <p id="install-feature-description">Usa «Instalar app» para añadir este calendario a tu pantalla de inicio y abrirlo en su propia ventana. Necesitarás conexión para cargar las sorpresas y validar sus fechas.</p>
                </div>
            </section>
            <section class="about-feature">
                <span aria-hidden="true">✉</span>
                <div>
                    <h3>Una carta para el final</h3>
                    <p>Al llegar el 31 y abrir todas las sorpresas, encontrarás una última carta escrita especialmente para cuando me extrañes.</p>
                </div>
            </section>
        </div>
        <p class="about-dedication">Esta página es solo tuya, Carolina. La hice con todo mi amor para celebrar nuestra primera Navidad y todo lo bonito que todavía nos espera. ♡</p>
        <button class="modal-close about-close" id="about-close" type="button">Volver a nuestro calendario <span aria-hidden="true">♡</span></button>
    </dialog>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
        const snowField = document.querySelector('.snow');
        const particleCount = window.matchMedia('(max-width: 520px)').matches ? 18 : 32;

        for (let index = 0; index < particleCount; index++) {
            const particle = document.createElement('span');
            const isHeart = index % 11 === 0;
            const isSparkle = !isHeart && index % 7 === 0;
            const isPetal = !isHeart && !isSparkle && index % 13 === 0;
            particle.className = isHeart
                ? 'snowflake snowflake--heart'
                : (isSparkle ? 'snowflake snowflake--sparkle' : (isPetal ? 'snowflake snowflake--petal' : 'snowflake'));
            particle.textContent = isHeart ? '♡' : (isSparkle ? '✧' : (isPetal ? '✿' : (index % 9 === 0 ? '❄' : '·')));
            particle.style.left = Math.random() * 100 + '%';
            particle.style.setProperty('--flake-size', (8 + Math.random() * 12) + 'px');
            particle.style.setProperty('--drift', (Math.random() * 120 - 60) + 'px');
            particle.style.animationDuration = (12 + Math.random() * 15) + 's';
            particle.style.animationDelay = -(Math.random() * 24) + 's';
            snowField.appendChild(particle);
        }

        const isStaticExport = <?= $staticExport ? 'true' : 'false' ?>;
        const staticSurprises = <?= json_encode($staticSurprises, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const staticDailySongs = <?= json_encode($staticExport ? $dailySongs : null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const staticDailyCopy = <?= json_encode($staticExport ? $dailyHomepageCopy : null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const staticFinalLetter = <?= json_encode($staticExport ? $finalLetter : null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        const csrfToken = <?= json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const calendarTimeZone = <?= json_encode(date_default_timezone_get(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const serverClock = document.getElementById('server-clock');
        let serverTimeAnchorMs = isStaticExport ? Date.now() : <?= $serverTimeMs ?>;
        let serverPerformanceAnchorMs = performance.now();
        let clockSyncFailed = false;
        let clockSyncInProgress = false;
        const dialog = document.getElementById('surprise-dialog');
        const aboutDialog = document.getElementById('about-dialog');
        const menuButton = document.getElementById('menu-toggle');
        const installButton = document.getElementById('install-app');
        const aboutCloseButton = document.getElementById('about-close');
        const songPanel = document.getElementById('modal-song');
        const songTitle = document.getElementById('modal-song-title');
        const songArtist = document.getElementById('modal-song-artist');
        const songLink = document.getElementById('modal-song-link');
        const closeButton = document.getElementById('modal-close');
        const letterButton = document.getElementById('letter-trigger');
        const musicButton = document.getElementById('music-toggle');
        const imageFrame = document.getElementById('modal-image-frame');
        const surpriseImage = document.getElementById('surprise-image');
        const toast = document.getElementById('toast');
        const countLabel = document.getElementById('progress-count');
        const fill = document.getElementById('progress-fill');
        const progress = document.querySelector('.progress-track');
        const progressMessage = document.getElementById('progress-message');
        const calendarCard = document.getElementById('calendar-card');
        const dailyDescription = document.getElementById('daily-description');
        const dailyWhisper = document.getElementById('daily-whisper-text');
        const dailyLoveNote = document.getElementById('daily-love-note');
        const reminderButton = document.getElementById('reminder-toggle');
        const reminderStatus = document.getElementById('reminder-status');
        const reminderSchedule = <?= json_encode($staticExport ? $staticReminderSchedule : $reminderSchedule, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const nativeCalendarBridge = window.ReactNativeWebView;
        let reminderIndex = 0;
        let reminderTimer;
        let toastTimer;
        let audioContext;
        let musicGain;
        let musicTimer;
        let musicBeat = 0;
        let musicPlaying = false;
        let deferredInstallPrompt = null;
        const beatDuration = 60 / 72;
        const chords = [
            [261.63, 329.63, 392.00],
            [220.00, 261.63, 329.63],
            [174.61, 220.00, 261.63],
            [196.00, 246.94, 293.66]
        ];
        const melody = [523.25, null, 392.00, 440.00, 523.25, null, 440.00, 392.00, 349.23, null, 392.00, 440.00, 392.00, null, 329.63, null];

        window.calendarNativeReminderResult = function (result) {
            if (!result || typeof result.success !== 'boolean' || typeof result.message !== 'string') return;

            reminderStatus.textContent = result.message;
            if (result.success) {
                reminderButton.setAttribute('aria-pressed', 'true');
                reminderButton.textContent = 'Recordatorios activados ♡';
            }
        };

        function showToast(message) {
            toast.textContent = message;
            toast.classList.add('is-visible');
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(function () {
                toast.classList.remove('is-visible');
            }, 4000);
        }

        function getServerTimeMs() {
            return serverTimeAnchorMs + (performance.now() - serverPerformanceAnchorMs);
        }

        function getCalendarDateParts() {
            const parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: calendarTimeZone,
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).formatToParts(new Date(getServerTimeMs()));
            return parts.reduce(function (date, part) {
                if (part.type !== 'literal') date[part.type] = Number(part.value);
                return date;
            }, {});
        }

        function getCalendarThemeDay() {
            const date = getCalendarDateParts();
            if (date.year < <?= CALENDAR_YEAR ?> || (date.year === <?= CALENDAR_YEAR ?> && date.month < 12)) return 1;
            if (date.year > <?= CALENDAR_YEAR ?> || (date.year === <?= CALENDAR_YEAR ?> && date.month > 12)) return 31;
            return date.day;
        }

        function isCalendarDayUnlocked(day) {
            const date = getCalendarDateParts();
            return date.year > <?= CALENDAR_YEAR ?> ||
                (date.year === <?= CALENDAR_YEAR ?> && (date.month > 12 || (date.month === 12 && date.day >= day)));
        }

        function updateServerClockDisplay() {
            const now = new Date(getServerTimeMs());
            serverClock.textContent = new Intl.DateTimeFormat('es-EC', {
                timeZone: calendarTimeZone,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            }).format(now);
            serverClock.dateTime = now.toISOString();
        }

        function animateElement(element, keyframes, options) {
            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
                typeof element.animate === 'function') {
                element.animate(keyframes, options);
            }
        }

        async function synchronizeServerClock() {
            if (clockSyncInProgress) return;
            clockSyncInProgress = true;

            if (isStaticExport) {
                serverTimeAnchorMs = Date.now();
                serverPerformanceAnchorMs = performance.now();
                updateServerClockDisplay();
                processReminders();
                clockSyncInProgress = false;
                return;
            }

            try {
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ server_clock: true, csrf: csrfToken }),
                    cache: 'no-store'
                });
                const result = await response.json();
                if (!response.ok || !result.success || !Number.isFinite(result.server_time_ms)) {
                    throw new Error(result.message || 'El servidor no devolvió una hora válida.');
                }

                const responseReceivedAt = performance.now();
                serverTimeAnchorMs = result.server_time_ms;
                serverPerformanceAnchorMs = responseReceivedAt;
                updateServerClockDisplay();
                processReminders();

                if (clockSyncFailed) {
                    showToast('La hora volvió a sincronizarse con el servidor.');
                    clockSyncFailed = false;
                }
            } catch (error) {
                if (!clockSyncFailed) {
                    showToast('No se pudo sincronizar la hora con el servidor: ' + error.message);
                }
                clockSyncFailed = true;
            } finally {
                clockSyncInProgress = false;
            }
        }

        function showLockedDayNotice() {
            songPanel.hidden = true;
            document.getElementById('surprise-date').textContent = 'ESA FECHA SIGUE CERRADA ♡';
            document.getElementById('surprise-title').textContent = '¡Aún no, mi amor!';
            document.getElementById('surprise-message').textContent =
                'Parece que tengo una novia un poco desesperada por abrir sus sorpresas ♡ Esta todavía está guardada; vuelve cuando llegue su día.';
            document.querySelector('.modal-ornament').textContent = '♡';
            imageFrame.hidden = true;
            showSurpriseDialog();
        }

        function showSurpriseDialog() {
            dialog.showModal();
            document.getElementById('surprise-title').focus({ preventScroll: true });
            dialog.scrollTop = 0;
        }

        function unlockCalendarDay(day) {
            const button = document.querySelector('.day[data-day="' + day + '"]');
            if (!button) return;

            applyDailyCalendarDesign(day);

            document.querySelectorAll('.day.is-today').forEach(function (todayButton) {
                todayButton.classList.remove('is-today');
                todayButton.removeAttribute('aria-current');
                const todayTag = todayButton.querySelector('.today-tag');
                if (todayTag) todayTag.remove();
            });

            button.disabled = false;
            button.dataset.available = 'true';
            button.classList.remove('is-locked');
            button.setAttribute('aria-label', 'Abrir sorpresa del ' + day + ' de diciembre');
            if (getCalendarDateParts().year === <?= CALENDAR_YEAR ?> &&
                getCalendarDateParts().month === 12 &&
                getCalendarDateParts().day === day) {
                button.classList.add('is-today');
                button.setAttribute('aria-current', 'date');
                button.querySelector('.day-mark').textContent = '✳';
                const todayTag = document.createElement('span');
                todayTag.className = 'today-tag';
                todayTag.textContent = 'HOY';
                button.appendChild(todayTag);
            } else {
                button.querySelector('.day-mark').textContent = button.classList.contains('is-opened') ? '✓' : '✳';
            }
            animateElement(button, [
                { opacity: 0.55, transform: 'scale(0.92)' },
                { offset: 0.72, transform: 'scale(1.06)' },
                { opacity: 1, transform: 'scale(1)' }
            ], { duration: 560, easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)' });
        }

        function applyDailyCalendarDesign(day) {
            const themeDay = Math.max(1, Math.min(31, day));
            const hue = (350 + ((themeDay - 1) * 11)) % 360;
            calendarCard.dataset.calendarTheme = String(themeDay);
            calendarCard.dataset.calendarLayout = String((themeDay - 1) % 4);
            calendarCard.style.setProperty('--calendar-hue', hue + 'deg');
        }

        function applyDailyHomepageCopy(copy) {
            dailyDescription.textContent = copy.description;
            dailyWhisper.textContent = copy.whisper;
            dailyLoveNote.textContent = copy.love_note;
            [dailyDescription, dailyWhisper, dailyLoveNote].forEach(function (element, index) {
                animateElement(element, [
                    { opacity: 0.45, transform: 'translateY(6px)' },
                    { opacity: 1, transform: 'translateY(0)' }
                ], {
                    duration: 420,
                    delay: index * 70,
                    easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)'
                });
            });
        }

        async function refreshDailyHomepageCopy() {
            if (isStaticExport) {
                applyDailyHomepageCopy(staticDailyCopy[getCalendarThemeDay()]);
                return;
            }

            try {
                const response = await fetch(window.location.pathname, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ daily_copy: true, csrf: csrfToken })
                });
                const result = await response.json();
                if (!response.ok || !result.success || !result.copy ||
                    typeof result.copy.description !== 'string' ||
                    typeof result.copy.whisper !== 'string' ||
                    typeof result.copy.love_note !== 'string') {
                    throw new Error(result.message || 'El servidor no pudo cargar las frases de hoy.');
                }

                applyDailyHomepageCopy(result.copy);
            } catch (error) {
                showToast('No se pudieron actualizar las frases del día: ' + error.message);
            }
        }

        const openedDaysStorageKey = 'carolina-calendar-opened-days-<?= CALENDAR_YEAR ?>';

        function readStaticOpenedDays() {
            try {
                const savedDays = JSON.parse(localStorage.getItem(openedDaysStorageKey) || '[]');
                if (!Array.isArray(savedDays) || savedDays.some(function (day) {
                    return !Number.isInteger(day) || day < 1 || day > 31;
                })) {
                    throw new Error('El progreso guardado no tiene el formato esperado.');
                }
                return Array.from(new Set(savedDays));
            } catch (error) {
                showToast('No se pudo leer el progreso guardado: ' + error.message);
                return [];
            }
        }

        function saveStaticOpenedDays(days) {
            try {
                localStorage.setItem(openedDaysStorageKey, JSON.stringify(days));
            } catch (error) {
                showToast('No se pudo guardar el progreso en este teléfono: ' + error.message);
            }
        }

        function updateProgress(openedCount) {
            countLabel.firstChild.textContent = openedCount + ' ';
            fill.style.width = (openedCount / 31 * 100) + '%';
            progress.setAttribute('aria-valuenow', openedCount);
            progressMessage.textContent = openedCount === 31
                ? 'Abriste los 31 momentitos. Gracias por compartir este diciembre conmigo.'
                : openedCount === 0
                    ? 'Un mes entero de pequeños momentos.'
                    : 'Ya abriste ' + openedCount + ' de nuestros 31 momentitos.';
        }

        function restoreStaticProgress() {
            if (!isStaticExport) return;
            const openedDays = readStaticOpenedDays();
            openedDays.forEach(function (day) {
                const button = document.querySelector('.day[data-day="' + day + '"]');
                if (!button) return;
                button.classList.add('is-opened');
                button.querySelector('.day-mark').textContent = '✓';
            });
            updateProgress(openedDays.length);
            if (isCalendarDayUnlocked(31) && openedDays.length === 31) {
                letterButton.disabled = false;
                letterButton.firstChild.textContent = 'Abrir mi carta ';
            }
        }

        function processReminders() {
            window.clearTimeout(reminderTimer);
            const dueReminders = [];
            while (reminderIndex < reminderSchedule.length && reminderSchedule[reminderIndex].at <= getServerTimeMs()) {
                dueReminders.push(reminderSchedule[reminderIndex]);
                reminderIndex++;
            }

            dueReminders.forEach(function (reminder) {
                unlockCalendarDay(reminder.day);
            });

            if (dueReminders.length > 0) {
                refreshDailyHomepageCopy();
            }

            if (dueReminders.length > 0 && 'Notification' in window && Notification.permission === 'granted') {
                const reminder = dueReminders[dueReminders.length - 1];
                try {
                    const notification = new Notification('Ya puedes abrir el día ' + reminder.day + ' ♡', {
                        body: 'Tu siguiente sorpresa de diciembre te está esperando.',
                        tag: 'calendar-day-' + reminder.day
                    });
                    notification.addEventListener('click', function () {
                        window.focus();
                        notification.close();
                    });
                    showToast('Ya puedes abrir la sorpresa del día ' + reminder.day + '.');
                } catch (error) {
                    reminderStatus.textContent = 'No se pudo mostrar el aviso. Revisa los permisos de notificación del navegador.';
                    showToast('No se pudo enviar el recordatorio: ' + error.message);
                }
            }

            if (reminderIndex < reminderSchedule.length) {
                reminderTimer = window.setTimeout(
                    processReminders,
                    Math.max(0, reminderSchedule[reminderIndex].at - getServerTimeMs())
                );
            } else if (reminderSchedule.length > 0) {
                reminderStatus.textContent = 'Ya puedes abrir todas las sorpresas. ♡';
            }
            if (isStaticExport) reminderButton.disabled = reminderIndex >= reminderSchedule.length;
        }

        async function activateReminders() {
            if (nativeCalendarBridge && typeof nativeCalendarBridge.postMessage === 'function') {
                reminderStatus.textContent = 'Preparando los avisos en este teléfono…';
                nativeCalendarBridge.postMessage(JSON.stringify({
                    type: 'calendar:activate-reminders',
                    reminders: reminderSchedule.filter(function (reminder) {
                        return reminder.at > getServerTimeMs();
                    })
                }));
                return;
            }

            if (!window.isSecureContext || !('Notification' in window)) {
                reminderStatus.textContent = 'Este navegador no permite notificaciones aquí. Necesitas un sitio HTTPS o localhost.';
                reminderButton.disabled = true;
                return;
            }

            if (Notification.permission === 'denied') {
                reminderStatus.textContent = 'Están bloqueadas: abre el candado junto a la dirección → Notificaciones → Permitir y recarga esta página.';
                reminderButton.disabled = true;
                return;
            }

            try {
                const permission = Notification.permission === 'granted'
                    ? 'granted'
                    : await Notification.requestPermission();
                if (permission !== 'granted') {
                    reminderStatus.textContent = 'Elige «Permitir» en el aviso del navegador. Si lo bloqueaste, actívalo desde el candado de la dirección → Notificaciones y recarga.';
                    return;
                }

                reminderButton.setAttribute('aria-pressed', 'true');
                reminderButton.textContent = 'Recordatorios activados ♡';
                reminderStatus.textContent = 'Te avisaré a medianoche cuando se abra el siguiente día. Deja esta página abierta.';
                processReminders();
            } catch (error) {
                reminderStatus.textContent = 'No se pudieron activar los avisos del navegador.';
                showToast('No se pudieron activar los recordatorios: ' + error.message);
            }
        }

        if (isStaticExport) {
            restoreStaticProgress();
            refreshDailyHomepageCopy();
        }

        if (reminderButton) {
            reminderButton.addEventListener('click', activateReminders);
            if (!window.isSecureContext || !('Notification' in window)) {
                reminderButton.disabled = true;
                reminderStatus.textContent = 'Este navegador no permite notificaciones aquí. Necesitas un sitio HTTPS o localhost.';
            } else if (Notification.permission === 'granted') {
                reminderButton.setAttribute('aria-pressed', 'true');
                reminderButton.textContent = 'Recordatorios activados ♡';
                reminderStatus.textContent = 'Te avisaré a medianoche cuando se abra el siguiente día. Deja esta página abierta.';
            } else if (Notification.permission === 'denied') {
                reminderButton.disabled = true;
                reminderStatus.textContent = 'Están bloqueadas: abre el candado junto a la dirección → Notificaciones → Permitir y recarga esta página.';
            }
            processReminders();
        }

        window.addEventListener('focus', function () {
            synchronizeServerClock();
            processReminders();
        });
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                synchronizeServerClock();
                processReminders();
            }
        });
        updateServerClockDisplay();
        window.setInterval(updateServerClockDisplay, 1000);
        window.setInterval(synchronizeServerClock, 60000);
        synchronizeServerClock();

        function playTone(frequency, start, duration, volume, type) {
            const oscillator = audioContext.createOscillator();
            const envelope = audioContext.createGain();
            oscillator.type = type;
            oscillator.frequency.setValueAtTime(frequency, start);
            envelope.gain.setValueAtTime(0.0001, start);
            envelope.gain.linearRampToValueAtTime(volume, start + 0.18);
            envelope.gain.exponentialRampToValueAtTime(0.0001, start + duration);
            oscillator.connect(envelope);
            envelope.connect(musicGain);
            oscillator.start(start);
            oscillator.stop(start + duration + 0.02);
        }

        function scheduleMusicBeat() {
            const start = audioContext.currentTime + 0.05;
            const chord = chords[Math.floor(musicBeat / 8) % chords.length];

            if (musicBeat % 8 === 0) {
                chord.forEach(function (frequency) {
                    playTone(frequency, start, 3.2, 0.035, 'triangle');
                });
                playTone(chord[0] / 2, start, 3.2, 0.045, 'sine');
            }

            const note = melody[musicBeat % melody.length];
            if (note !== null) {
                playTone(note, start, 1.15, 0.075, 'sine');
            }
            musicBeat++;
        }

        async function toggleMusic() {
            if (musicPlaying) {
                musicPlaying = false;
                window.clearInterval(musicTimer);
                musicTimer = null;
                musicGain.gain.setTargetAtTime(0, audioContext.currentTime, 0.35);
            } else {
                try {
                    const AudioContextConstructor = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContextConstructor) {
                        throw new Error('Tu navegador no admite música ambiental.');
                    }

                    if (!audioContext) {
                        audioContext = new AudioContextConstructor();
                        musicGain = audioContext.createGain();
                        musicGain.gain.value = 0;
                        musicGain.connect(audioContext.destination);
                    }

                    await audioContext.resume();
                    musicGain.gain.setTargetAtTime(0.62, audioContext.currentTime, 0.4);
                    musicPlaying = true;
                    scheduleMusicBeat();
                    musicTimer = window.setInterval(scheduleMusicBeat, beatDuration * 1000);
                } catch (error) {
                    showToast('No se pudo activar la música: ' + error.message);
                }
            }

            musicButton.setAttribute('aria-pressed', String(musicPlaying));
            musicButton.setAttribute('aria-label', musicPlaying ? 'Pausar música ambiental' : 'Activar música ambiental');
            musicButton.querySelector('.music-label').textContent = musicPlaying ? 'PAUSAR' : 'MÚSICA';
            musicButton.classList.toggle('is-playing', musicPlaying);
        }

        menuButton.addEventListener('click', function () {
            menuButton.setAttribute('aria-expanded', 'true');
            aboutDialog.showModal();
            document.getElementById('about-title').focus({ preventScroll: true });
            aboutDialog.scrollTop = 0;
        });

        aboutCloseButton.addEventListener('click', function () {
            aboutDialog.close();
        });

        aboutDialog.addEventListener('close', function () {
            menuButton.setAttribute('aria-expanded', 'false');
        });

        aboutDialog.addEventListener('click', function (event) {
            if (event.target === aboutDialog) aboutDialog.close();
        });

        musicButton.addEventListener('click', toggleMusic);

        surpriseImage.addEventListener('error', function () {
            imageFrame.hidden = true;
            showToast('No se pudo cargar la ilustración de esta sorpresa.');
        });

        document.querySelectorAll('.day').forEach(function (button) {
            button.addEventListener('click', async function () {
                if (button.dataset.available !== 'true') {
                    showLockedDayNotice();
                    return;
                }

                button.disabled = true;
                button.classList.add('is-loading');
                try {
                    let result;
                    const day = Number(button.dataset.day);
                    if (isStaticExport) {
                        if (!isCalendarDayUnlocked(day)) {
                            showLockedDayNotice();
                            return;
                        }
                        const surprise = staticSurprises[day];
                        const openedDays = readStaticOpenedDays();
                        if (!Array.isArray(surprise) || !staticDailySongs[day]) {
                            throw new Error('No se pudo cargar el contenido de esta fecha.');
                        }
                        if (!openedDays.includes(day)) {
                            openedDays.push(day);
                            saveStaticOpenedDays(openedDays);
                        }
                        result = {
                            day: day,
                            title: surprise[0],
                            message: surprise[1],
                            image: surprise[2],
                            song: staticDailySongs[day],
                            opened: openedDays.length,
                            letterAvailable: isCalendarDayUnlocked(31) && openedDays.length === 31
                        };
                    } else {
                        const response = await fetch(window.location.pathname, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({ day: day, csrf: csrfToken })
                        });
                        result = await response.json();
                        if (!response.ok || !result.success) {
                            throw new Error(result.message || 'No se pudo abrir esta sorpresa. Inténtalo de nuevo.');
                        }
                    }

                    document.getElementById('surprise-date').textContent =
                        'TU SORPRESA DEL ' + String(result.day).padStart(2, '0') + ' DE DICIEMBRE';
                    document.getElementById('surprise-title').textContent = result.title;
                    document.getElementById('surprise-message').textContent = result.message;
                    if (!result.song || typeof result.song.title !== 'string' ||
                        typeof result.song.artist !== 'string') {
                        throw new Error('No se pudo cargar la canción de esta fecha.');
                    }
                    songTitle.textContent = result.song.title;
                    songArtist.textContent = result.song.artist;
                    if (result.day === 21) {
                        songLink.href = 'https://www.youtube.com/watch?v=4DO8GsIYfhQ';
                        songLink.textContent = '♫ Reproducir nuestra canción en YouTube';
                    } else {
                        songLink.href = 'https://www.youtube.com/results?search_query=' +
                            encodeURIComponent(result.song.artist + ' ' + result.song.title + ' official audio');
                        songLink.textContent = '♫ Buscar esta canción en YouTube';
                    }
                    songPanel.hidden = false;
                    surpriseImage.alt = 'Ilustración para Carolina: ' + result.title;
                    imageFrame.classList.toggle('is-photo', result.image.startsWith('data:image/jpeg'));
                    surpriseImage.src = result.image;
                    imageFrame.hidden = false;
                    if (!button.classList.contains('is-opened')) {
                        button.classList.add('is-opened');
                        button.querySelector('.day-mark').textContent = '✓';
                    }
                    updateProgress(result.opened);
                    if (result.letterAvailable) {
                        letterButton.disabled = false;
                        letterButton.firstChild.textContent = 'Abrir mi carta ';
                    }
                    showSurpriseDialog();
                } catch (error) {
                    showToast(error.message);
                } finally {
                    button.disabled = false;
                    button.classList.remove('is-loading');
                }
            });
        });

        letterButton.addEventListener('click', async function () {
            letterButton.disabled = true;
            try {
                let result;
                if (isStaticExport) {
                    if (!isCalendarDayUnlocked(31) || readStaticOpenedDays().length !== 31) {
                        throw new Error('Todavía no puedes abrir la carta.');
                    }
                    result = staticFinalLetter;
                } else {
                    const response = await fetch(window.location.pathname, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ letter: true, csrf: csrfToken })
                    });
                    result = await response.json();
                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Todavía no puedes abrir la carta.');
                    }
                }

                document.getElementById('surprise-date').textContent = 'UNA CARTA PARA CUANDO ME EXTRAÑES';
                document.getElementById('surprise-title').textContent = result.title;
                document.getElementById('surprise-message').textContent = result.message;
                surpriseImage.alt = 'Ilustración para Carolina: ' + result.title;
                imageFrame.classList.remove('is-photo');
                surpriseImage.src = result.image;
                imageFrame.hidden = false;
                showSurpriseDialog();
            } catch (error) {
                showToast(error.message);
            } finally {
                letterButton.disabled = false;
            }
        });

        closeButton.addEventListener('click', function () {
            dialog.close();
        });

        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });

        function isInstalledApp() {
            return window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
        }

        if (nativeCalendarBridge || isInstalledApp()) {
            installButton.hidden = true;
        }
        if (nativeCalendarBridge) {
            document.getElementById('install-feature-description').textContent =
                isStaticExport
                    ? 'Ya estás usando la app instalada en tu teléfono. Las fechas se desbloquean según el reloj del dispositivo.'
                    : 'Ya estás usando la app instalada en tu teléfono. Necesitarás conexión para cargar las sorpresas y validar sus fechas.';
        }

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferredInstallPrompt = event;
        });

        window.addEventListener('appinstalled', function () {
            deferredInstallPrompt = null;
            installButton.hidden = true;
        });

        installButton.addEventListener('click', async function () {
            if (!window.isSecureContext) {
                showToast('Para instalarla necesitas abrir esta página con HTTPS o desde localhost.');
                return;
            }

            if (deferredInstallPrompt) {
                const installPrompt = deferredInstallPrompt;
                deferredInstallPrompt = null;
                try {
                    installPrompt.prompt();
                    const choice = await installPrompt.userChoice;
                    if (choice.outcome === 'accepted') {
                        showToast('Instalación iniciada. Ya puedes abrirla desde tu pantalla de inicio. ♡');
                    }
                } catch (error) {
                    showToast('No se pudo iniciar la instalación: ' + error.message);
                }
                return;
            }

            const isIos = /iPhone|iPad|iPod/i.test(navigator.userAgent) ||
                (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
            if (isIos) {
                showToast('En Safari, toca Compartir y elige «Añadir a pantalla de inicio».');
            } else {
                showToast('Abre el menú del navegador y elige «Instalar aplicación» o «Instalar sitio como app».');
            }
        });

        if ('serviceWorker' in navigator && window.isSecureContext) {
            navigator.serviceWorker.register('service-worker.js').catch(function (error) {
                showToast('No se pudo preparar la instalación como app: ' + error.message);
            });
        }
    </script>
</body>
</html>
