<section class="candidate-process-form candidate-modal-form candidate-stage-change-form candidate-batch-card" data-stage-fields>                    <div class="candidate-current-stage"><span>Tahap saat ini</span><strong><?= esc($application['status_label']) ?></strong></div>
                    <?php if ($application['process_steps'] !== []): ?>
                        <div class="candidate-process-progress candidate-stage-flow">
                            
                            <div class="candidate-process-progress-scroll">
                                <ol class="candidate-process-stepper" style="--candidate-step-count: <?= count($application['process_steps']) ?>" aria-label="Urutan tahapan rekrutmen">
                                    <?php foreach ($application['process_steps'] as $step): $progressState = (string) $step['progress_state']; ?>
                                        <li class="is-<?= esc($progressState, 'attr') ?>" <?= $progressState === 'current' ? 'aria-current="step"' : '' ?>>
                                            <span class="candidate-process-marker"><?= (int) $step['display_order'] ?></span>
                                            <strong><?= esc($step['name']) ?></strong>
                                            <small><?= esc($progressLabels[$progressState] ?? 'Akan datang') ?></small>
                                        </li>
                                    <?php endforeach ?>
                                </ol>
                            </div>
                        </div>
                    <?php endif ?>
                    <label>Tahap berikutnya<select name="changes[<?= (int) $application['id'] ?>][stage]" data-candidate-stage-select><option value="">Tidak diubah</option><?php foreach ($application['available_stages'] as $stage): ?><option value="<?= esc($stage['code'], 'attr') ?>" data-stage-id="<?= (int) $stage['id'] ?>" data-schedulable="<?= (int) ($stage['is_schedulable'] ?? 0) ?>"><?= esc($stage['name']) ?></option><?php endforeach ?></select><small>Pilih tahap baru hanya untuk lamaran yang ingin diubah.</small></label>
                    <section class="candidate-schedule-fields" data-candidate-schedule-fields hidden>
                        <div class="candidate-schedule-fields-heading"><strong>Jadwal seleksi</strong><small>Wajib diisi untuk tahap yang dipilih.</small></div>
                        <?= view('admin/partials/agenda_schedule_picker', ['agendaOptions' => $agendaOptions ?? [], 'agendaFieldName' => 'changes[' . (int) $application['id'] . '][agenda_id]', 'agendaStageId' => 0], ['saveData' => false]) ?>
                        <label>Tanggal dan jam<input type="datetime-local" name="changes[<?= (int) $application['id'] ?>][scheduled_at]" data-schedule-required><small>Boleh diisi dengan waktu yang sudah lewat jika seleksi sudah dilaksanakan.</small></label>
                        <label>Batas konfirmasi<input type="datetime-local" name="changes[<?= (int) $application['id'] ?>][confirmation_deadline_at]" data-schedule-required></label>
                        <label>PIC / interviewer<select name="changes[<?= (int) $application['id'] ?>][pic_user_id]" data-schedule-required><option value="">Pilih PIC</option><?php foreach ($picUsers as $pic): ?><option value="<?= (int) $pic['id'] ?>" <?= (int) ($auth['user_id'] ?? 0) === (int) $pic['id'] ? 'selected' : '' ?>><?= esc($pic['full_name']) ?></option><?php endforeach ?></select></label>
                        <label>Lokasi atau link meeting<input type="text" name="changes[<?= (int) $application['id'] ?>][venue]" maxlength="1000" placeholder="Ruang HRD atau https://meet.google.com/..." data-schedule-required></label>
                        <label class="candidate-process-note">Instruksi kandidat<textarea name="changes[<?= (int) $application['id'] ?>][instructions]" rows="3" maxlength="5000" placeholder="Contoh: Hadir 15 menit lebih awal dan membawa alat tulis."></textarea></label>
                    </section>
                    <div class="candidate-rejection-context" data-candidate-rejection-context hidden><strong>Lamaran ini akan ditandai gugur</strong><small>Tahap gugur dicatat sesuai tahap saat ini pada lamaran ini.</small></div>
                    <label data-candidate-rejection-reason hidden>Alasan gugur<select name="changes[<?= (int) $application['id'] ?>][rejection_template_id]"><option value="">Pilih alasan gugur</option><?php foreach ($rejectionTemplates as $template): ?><option value="<?= (int) $template['id'] ?>"><?= esc($template['title']) ?></option><?php endforeach ?></select></label>
                    <label class="candidate-process-note">Catatan internal<textarea name="changes[<?= (int) $application['id'] ?>][notes]" rows="2" maxlength="2000" placeholder="Opsional, tersimpan pada riwayat status"></textarea></label>
</section>
