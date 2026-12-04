<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AboutCardModel;
use App\Models\SettingModel;

class About extends BaseController
{
    protected AboutCardModel $cardModel;
    protected SettingModel $settingModel;

    public function __construct()
    {
        $this->cardModel    = new AboutCardModel();
        $this->settingModel = new SettingModel();
    }

    /**
     * Vista principal del módulo "Administrar sección Nosotros"
     */
    public function index()
    {
        $aboutTitle       = setting('about_title', '¿Quiénes somos?');
        $aboutSubtitle    = setting('about_subtitle', 'Nuestra Historia');
        $aboutDescription = setting('about_description', '<p class="text-muted lh-lg">Somos una pastelería artesanal con más de 10 años de experiencia creando postres únicos. Cada producto que sale de nuestras manos está hecho con ingredientes frescos y mucho amor.</p><p class="text-muted lh-lg">Desde nuestras tortas personalizadas para bodas y cumpleaños, hasta nuestros deliciosos postres del día, todo en <strong>Dulce Gracia</strong> está pensado para hacerte sonreír.</p>');
        $aboutImage       = setting('about_image', 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?q=80&w=900&auto=format&fit=crop');

        $cards = $this->cardModel->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        $data = [
            'title'            => 'Administrar Sección Nosotros | Admin',
            'aboutTitle'       => $aboutTitle,
            'aboutSubtitle'    => $aboutSubtitle,
            'aboutDescription' => $aboutDescription,
            'aboutImage'       => $aboutImage,
            'cards'            => $cards
        ];

        return view('admin/about/index', $data);
    }

    /**
     * Actualizar contenido general (título, subtítulo, descripción enriquecida y fotografía)
     */
    public function updateGeneral()
    {
        $rules = [
            'about_title'       => 'required|min_length[3]|max_length[150]',
            'about_subtitle'    => 'permit_empty|max_length[150]',
            'about_description' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title       = trim((string)$this->request->getPost('about_title'));
        $subtitle    = trim((string)$this->request->getPost('about_subtitle'));
        $description = (string)$this->request->getPost('about_description');

        // Sanitización contra XSS (evitar scripts, iframes, objetos, atributos de eventos maliciosos)
        $cleanDescription = $this->sanitizeHtml($description);

        // Guardar textos en la tabla settings
        $this->saveSetting('about_title', $title, 'Título de la sección Nosotros');
        $this->saveSetting('about_subtitle', $subtitle, 'Subtítulo o encabezado de Nosotros');
        $this->saveSetting('about_description', $cleanDescription, 'Descripción enriquecida de Nosotros');

        // Manejo de carga de imagen segura (JPG, JPEG, PNG, WebP)
        $imageFile = $this->request->getFile('about_image_file');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $mimeType = $imageFile->getMimeType();
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($mimeType, $allowedMimes)) {
                return redirect()->back()->withInput()->with('error', 'Formato de imagen inválido. Solo se admiten archivos JPG, PNG y WebP.');
            }

            // Validar tamaño máximo: 3 MB
            if ($imageFile->getSizeByUnit('mb') > 3.0) {
                return redirect()->back()->withInput()->with('error', 'El tamaño de la imagen no debe superar los 3 MB.');
            }

            $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'about';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }

            // Generar nombre de archivo único y seguro
            $extension = $imageFile->guessExtension() ?: 'jpg';
            $safeName  = 'about_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;

            try {
                $imageFile->move($uploadDir, $safeName);
                $newImageUrl = base_url('uploads/about/' . $safeName);

                // Obtener imagen anterior para eliminarla de forma segura si era un archivo local subido
                $oldImage = setting('about_image', '');
                $this->saveSetting('about_image', $newImageUrl, 'Fotografía principal de la sección Nosotros');

                // Si la anterior era un archivo local en uploads/about, removerlo
                if ($oldImage && str_contains($oldImage, 'uploads/about/')) {
                    $oldBasename = basename(parse_url($oldImage, PHP_URL_PATH));
                    $oldFilePath = $uploadDir . DIRECTORY_SEPARATOR . $oldBasename;
                    if (is_file($oldFilePath) && $oldBasename !== $safeName) {
                        @unlink($oldFilePath);
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'Error al guardar fotografía de Nosotros: ' . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'No se pudo guardar la fotografía en el servidor.');
            }
        }

        return redirect()->to(base_url('admin/nosotros'))->with('success', 'El contenido de la sección Nosotros ha sido actualizado exitosamente.');
    }

    /**
     * Crear o Modificar Tarjeta de Nosotros
     */
    public function saveCard()
    {
        $cardId = (int) $this->request->getPost('card_id');

        $rules = [
            'title'       => 'required|min_length[2]|max_length[150]',
            'description' => 'required|min_length[5]',
            'icon'        => 'permit_empty|max_length[100]',
            'sort_order'  => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'       => trim((string)$this->request->getPost('title')),
            'description' => trim((string)$this->request->getPost('description')),
            'icon'        => trim((string)$this->request->getPost('icon')) ?: 'fas fa-heart',
            'sort_order'  => (int) ($this->request->getPost('sort_order') ?? 0),
            'status'      => $this->request->getPost('status') !== null ? (int)$this->request->getPost('status') : 1
        ];

        if ($cardId > 0) {
            $existing = $this->cardModel->find($cardId);
            if (!$existing) {
                return redirect()->back()->with('error', 'La tarjeta seleccionada no existe.');
            }
            $this->cardModel->update($cardId, $data);
            $msg = 'Tarjeta actualizada exitosamente.';
        } else {
            $this->cardModel->insert($data);
            $msg = 'Nueva tarjeta creada exitosamente.';
        }

        return redirect()->to(base_url('admin/nosotros'))->with('success', $msg);
    }

    /**
     * Activar o Desactivar Tarjeta
     */
    public function toggleCard($id)
    {
        $card = $this->cardModel->find($id);
        if (!$card) {
            return redirect()->back()->with('error', 'Tarjeta no encontrada.');
        }

        $newStatus = $card->status == 1 ? 0 : 1;
        $this->cardModel->update($id, ['status' => $newStatus]);

        $msg = $newStatus == 1 ? 'Tarjeta activada para mostrarse públicamente.' : 'Tarjeta desactivada (oculta al público).';
        return redirect()->to(base_url('admin/nosotros'))->with('success', $msg);
    }

    /**
     * Eliminar Tarjeta
     */
    public function deleteCard($id)
    {
        $card = $this->cardModel->find($id);
        if (!$card) {
            return redirect()->back()->with('error', 'Tarjeta no encontrada.');
        }

        $this->cardModel->delete($id);
        return redirect()->to(base_url('admin/nosotros'))->with('success', 'Tarjeta eliminada exitosamente.');
    }

    /**
     * Actualizar orden de las tarjetas (AJAX o formulario)
     */
    public function updateOrder()
    {
        $orderData = $this->request->getPost('order');
        if (is_array($orderData)) {
            foreach ($orderData as $cardId => $pos) {
                $this->cardModel->update((int)$cardId, ['sort_order' => (int)$pos]);
            }
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Orden de tarjetas actualizado.']);
            }
        }

        return redirect()->to(base_url('admin/nosotros'))->with('success', 'Orden de tarjetas actualizado correctamente.');
    }

    /**
     * Helper para guardar o actualizar un setting en la BD
     */
    protected function saveSetting(string $key, string $value, string $description = ''): void
    {
        $row = $this->settingModel->where('key', $key)->first();
        if ($row) {
            $this->settingModel->update($row->id, ['value' => $value]);
        } else {
            $this->settingModel->insert([
                'key'         => $key,
                'value'       => $value,
                'description' => $description
            ]);
        }
    }

    /**
     * Sanitizador HTML para prevenir XSS
     */
    protected function sanitizeHtml(string $html): string
    {
        // 1. Remover etiquetas peligrosas: script, iframe, object, embed, style, applet, form
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|applet|form|base|link|meta)[^>]*?>.*?<\s*\/\s*\1\s*>/is', '', $html);
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed|applet|form|base|link|meta)[^>]*?>/is', '', $clean);

        // 2. Remover atributos de JavaScript en línea (onload, onerror, onclick, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(["\']).*?\1/is', '', $clean);
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*[^ >]+/is', '', $clean);

        // 3. Remover pseudoprotocolos javascript: y data: en enlaces
        $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/is', 'href="#"', $clean);
        $clean = preg_replace('/src\s*=\s*(["\'])\s*javascript:[^"\']*\1/is', '', $clean);

        // 4. Permitir solo etiquetas HTML seguras para texto enriquecido
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><h5><h6><blockquote><a><span>';
        return strip_tags($clean, $allowedTags);
    }
}
