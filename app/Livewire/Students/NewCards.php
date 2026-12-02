<?php

namespace App\Livewire\Students;

use App\Models\Peoples;
use Livewire\Component;


use Illuminate\Support\Facades\Storage;

use App\Models\Admin\Settings\Settings;
use App\Traits\HandlesTmpUploads;
use Illuminate\Support\Str;

class NewCards extends Component
{
    public $showCards = false;
    public $inputSearch;
    public $students;
    public $selectedStudents = [];
    public $selectedStudentsView;
    public $free = false;

    use HandlesTmpUploads;

    public function render()
    {
        if (!empty($this->inputSearch)) {
            $this->students = Peoples::select('id', 'name', 'number', 'nick', 'sex', 'logo_path')
                ->where('type', 1)
                ->where('nick', 'LIKE', '%' . $this->inputSearch . '%')
                ->whereNotIn('id', $this->selectedStudents)
                ->orwhere('number', 'LIKE', '%' . $this->inputSearch . '%')
                ->orderBy('nick', 'asc')
                ->limit(10)
                ->get();
        } else {
            $this->students = '';
        }


        return view('livewire.students.new-cards');
    }
    public function showCardsModal()
    {
        $this->showCards = true;
    }

    public function selectPeople($id)
    {
        $this->selectedStudents[] = $id;
        $this->selectedStudentsView = Peoples::select('id', 'name', 'number', 'nick', 'sex', 'logo_path')
            ->whereIn('id', $this->selectedStudents)
            ->orderBy('nick', 'asc')
            ->limit(10)
            ->get();

        $this->inputSearch = '';
        // dd($this->selectedStudentsView);
    }
    public function removePeople($id)
    {
        $this->selectedStudents = array_diff($this->selectedStudents, [$id]);
        // dd($this->selectedStudents);
        $this->selectedStudentsView = Peoples::select('id', 'name', 'number', 'nick', 'sex', 'logo_path')
            ->whereIn('id', $this->selectedStudents)
            ->orderBy('nick', 'asc')
            ->limit(10)
            ->get();
        $this->inputSearch = '';
        // dd($this->selectedStudentsView);
    }
    public function printCards()
    {
        //Apagar itens do diretório temporário
        $this->clearTmpDirectory('public/pdf-tmp');

        $config = Settings::find(1);
        $company = $student?->al_class?->classGrade?->getCompany ?? false;
        $signature = false;
        if ($company) {
            $logoPath = Storage::exists('public/companies/' . $company->id)
                ? url('storage/companies/' . $company->id . '/' . $company->code_image . '_list.png')
                : url('storage/logos-school/logo-header.png');

            $files = Storage::files('public/companies/' . $company->id . '/signature');
        } else {
            $logoPath = url('storage/logos-school/logo-header.png');
        }

        // Crie uma instância do mPDF
        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            // 'orientation'        => 'P', //[P,L]
            'format' => 'A4-P',
            'margin_left'   => 15,
            'margin_top'    => 25,
            'default_font_size'  => 9,
            'default_font'  => 'arial',
        ]);
        // dd($config);
        $html = view(
            'livewire.students.cards.pdf',
            [
                'logoPath'          => $logoPath,
                'cards'             => $this->selectedStudentsView,
                'config'            => $config,
                'companies'         => $company,
                'free'              => $this->free,
                'color'             => '',
                'subtext'           => 'Crachas alunos novos',
            ]
        )->render();

        $mpdf->WriteHTML($html);

        // Salve o PDF temporariamente
        $file = trim('crachas_alunos_novos' . Str::uuid() . '.pdf');

        if (!is_dir(storage_path('app/public/pdf-tmp'))) {
            mkdir(storage_path('app/public/pdf-tmp'), 0775, true); // Cria o diretório, incluindo os subdiretórios, se necessário
        }

        $down = storage_path('app/public/pdf-tmp/' . $file);
        $pdfPath = url('storage/pdf-tmp/' . $file);

        $mpdf->Output($down, 'F');

        $this->dispatch('openPdfCards', pdfPath: $pdfPath);
    }
}
