<label class="candidate-process-note">Sumber jadwal
    <select name="<?= esc($agendaFieldName ?? 'agenda_id', 'attr') ?>" data-schedule-agenda data-fixed-stage="<?= (int) ($agendaStageId ?? 0) ?>">
        <option value="">Buat jadwal sendiri</option>
        <?php foreach ($agendaOptions ?? [] as $option): ?>
            <option value="<?= (int) $option['id'] ?>" data-stage-id="<?= (int) $option['stage_id'] ?>" data-agenda="<?= esc(json_encode($option, JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>"><?= esc($option['name']) ?> · <?= esc(date('d/m/Y H:i', strtotime($option['starts_at']))) ?> WIB · <?= esc($option['pic_name']) ?></option>
        <?php endforeach ?>
    </select>
    <small data-agenda-hint>Pilih agenda mendatang atau isi jadwal sendiri. Jika memilih agenda, lamaran langsung menjadi peserta saat disimpan.</small>
</label>