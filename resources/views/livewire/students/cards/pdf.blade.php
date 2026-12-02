<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Crachás alunos novos</title>
</head>
<style>
    * {
        margin: 0px;
        padding: 0px;
        font-family: arial;
    }

    .carteirinha {
        width: 100%;
    }

    .cartao {
        width: 8cm;
        height: 4cm;
        margin-top: 0px;
        margin-left: 1px;
        margin-right: 1px;
        margin-bottom: 0.5cm;
        float: left;
        border: solid 1px #000;
        /*background-image: url('assets/css/img/logo.png');
  background-repeat: no-repeat;
  background-position: right bottom;
  background-image-opacity: 0.3;*/
    }

    .logo {
        margin-top: 0.125cm;
        margin-left: 0.125cm;
        width: 1.5cm;
        float: left;
    }

    .frente {
        margin-top: 0.125cm;
        margin-left: 0.125cm;
        width: 8.875cm;
        height: 5cm;
        float: left;
    }

    .verso {
        /*background-image: url('storage/images/logos/img2.png');*/
        background-repeat: no-repeat;
        background-position: right bottom;
        background-image-opacity: 0.3;
        margin-top: 0.125cm;
        margin-left: 0.125cm;
        width: 8.875cm;
        height: 6.275cm;
        float: left;
    }

    .dadosVerso {
        width: 8cm;
        height: 3cm;
        margin-left: 0.2cm;
        float: left;
    }

    .assinatura {
        width: 100%;
        margin-left: 0.2cm;
        float: left;
    }

    .name {
        padding: 0px;
        margin: 0px;
        font-size: 24pt;
        font-family: arial;
        width: 100%;
        text-align: center;
        font-style: bold;
    }

    .number {
        padding: 0px;
        margin: 0px;
        font-size: 36pt;
        font-family: arial;
        width: 100%;
        text-align: center;
        font-style: bold;
    }

    .cabecalho-frente {
        margin-top: 0.2cm;
        width: 99%;
        height: 1cm;
        text-align: center;
        font-family: arial;
        font-style: bold;
        font-size: 10pt;
        margin-bottom: 0.2cm;
        color: #000;
    }


    .foto {
        width: 2.5cm;
        height: 2.175cm;
        margin-left: 0.125cm;
        /*border:solid 1px #000;*/
        float: left;
    }

    .foto img {
        height: 100%;
    }
</style>

<body>
    @foreach ($cards as $card)
        <div class="cartao">
            <div class="frente">
                <img class="logo" src="{{ url($logoPath) }}">
                <div class="cabecalho-frente">
                    @if ($free)
                        <strong style="color:red;"> AUTORIZADO A SAIR AO TERMINAR A AULA SEM A PRESENÇA DOS
                            RESPONSÁVEIS</strong>
                    @else
                        <strong style="color:red;"> SAÍDA DOMENTE COM A PRESENÇA DOS RESPONSÁVEIS</strong>
                    @endif
                </div>

                <div style="width: 100%;">
                    <div class="name">
                        Al. {{ $card->nick }} <br>
                        {{ $card->number }}
                    </div>
                    <div class="number">

                    </div>
                    <!-- Assinatura -->
                    <div>
                        <div style="width:100%;margin-top:10px; ">
                            <p style="width:95%;border-top: solid 0.8px #000;text-align:center;">Comandante da Cia</p>
                        </div>

                    </div>

                    <!-- Assinatura -->

                </div>
            </div>


        </div>
    @endforeach

</body>

</html>
