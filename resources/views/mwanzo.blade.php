@extends('layout')

@section('title', 'Mwanzo - Uzunguni SDA Church Mbeya')

@section('content')
<style>
    .welcome-hero {
        background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
        color: #ffffff;
        padding: 40px 28px;
        border-radius: 10px;
        margin-bottom: 28px;
        text-align: center;
    }
    .welcome-tag {
        display: inline-block;
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.14);
        padding: 5px 12px;
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .welcome-hero h1 {
        margin: 0 0 12px 0;
        font-size: clamp(26px, 4vw, 38px);
    }
    .welcome-hero p {
        margin: 0 auto 22px auto;
        max-width: 640px;
        color: #e2e8f0;
        line-height: 1.65;
    }
    .welcome-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .btn-primary-light {
        background: #ffffff;
        color: #0f172a;
        padding: 11px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
    .btn-secondary-outline {
        border: 1px solid rgba(255, 255, 255, 0.55);
        color: #ffffff;
        padding: 11px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
    .schedule-section h2 {
        margin: 0 0 6px 0;
        color: #1e3a5f;
        font-size: 24px;
    }
    .schedule-note {
        margin: 0 0 16px 0;
        color: #4b5563;
        font-size: 14px;
    }
    .schedule-table-wrap {
        overflow-x: auto;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
    }
    table.weekly-schedule {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
    }
    table.weekly-schedule th,
    table.weekly-schedule td {
        padding: 13px 16px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 15px;
    }
    table.weekly-schedule th {
        background: #eef4fa;
        color: #1e3a5f;
        font-weight: 700;
    }
    table.weekly-schedule tr.sabbath-row {
        background: #fffdf7;
        font-weight: 600;
    }
    table.weekly-schedule tr:last-child td {
        border-bottom: none;
    }
</style>

<section class="welcome-hero">
    <div class="welcome-tag">Karibu Sana</div>
    <h1>Karibu Uzunguni SDA Church Mbeya</h1>
    <p>
        Tunafurahi kukuona hapa. Hii ni nafasi yako ya kuungana nasi katika ibada,
        kujifunza Neno la Mungu, kupata matangazo ya kanisa, na kutuma maombi yako.
    </p>
    <div class="welcome-actions">
        <a href="/maombi#tuma-ombi" class="btn-primary-light">Tuma Ombi la Maombi</a>
        <a href="/matangazo" class="btn-secondary-outline">Angalia Matangazo</a>
    </div>
</section>

<section class="schedule-section">
    <h2>Ratiba ya Ibada ya Wiki Nzima</h2>
    <p class="schedule-note">
        Muda unaweza kubadilika kidogo kulingana na matukio maalum—hakiki ukurasa wa Matangazo kabla ya wiki kuanza.
    </p>

    <div class="schedule-table-wrap">
        <table class="weekly-schedule">
            <thead>
                <tr>
                    <th>Siku</th>
                    <th>Ibada / Kipindi</th>
                    <th>Muda</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Jumatatu</td>
                    <td>Maombi ya Asubuhi / Kujifunza Biblia Nyumbani</td>
                    <td>11:30 Jioni</td>
                </tr>
                <tr>
                    <td>Jumanne</td>
                    <td>Kikao cha Idara / Ziara za Washiriki</td>
                    <td>11:00 Jioni</td>
                </tr>
                <tr>
                    <td>Jumatano</td>
                    <td>Ibada ya Katikati ya Wiki na Maombi</td>
                    <td>11:00 Jioni</td>
                </tr>
                <tr>
                    <td>Alhamisi</td>
                    <td>Mazoezi ya Kwaya / Maandalizi ya Sabato</td>
                    <td>11:00 Jioni</td>
                </tr>
                <tr>
                    <td>Ijumaa</td>
                    <td>Maandalizi na Kuukaribisha Sabato</td>
                    <td>12:00 Jioni</td>
                </tr>
                <tr class="sabbath-row">
                    <td>Jumamosi (Sabato)</td>
                    <td>Shule ya Sabato, Ibada Kuu na Vipindi vya Mchana</td>
                    <td>02:30 Asubuhi – 11:30 Jioni</td>
                </tr>
                <tr>
                    <td>Jumapili</td>
                    <td>Huduma za Jamii / Mikutano Maalum ya Kanisa</td>
                    <td>Kulingana na Tangazo</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
