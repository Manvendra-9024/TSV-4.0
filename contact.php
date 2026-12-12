<?php
require_once 'includes/header.php';

$success = isset($_GET['status'])
    && $_GET['status'] === 'success';
?>

<main class="contact-page">

    <section class="section">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow"><?= t('contact_label') ?></span>
                <h1><?= t('contact_title') ?></h1>
                <p><?= t('contact_description') ?></p>
            </div>

            <?php if ($success): ?>
                <div class="form-success" role="status">
                    Thank you! Your inquiry has been submitted successfully.
                    Our team will contact you.
                </div>
            <?php endif; ?>

            <div class="contact-form-wrapper">

                <form action="process-inquiry.php" method="POST">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars(csrfToken()) ?>">

                    <!-- Honeypot spam field -->
                    <div class="honeypot" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text"
                               id="website"
                               name="website"
                               tabindex="-1"
                               autocomplete="off">
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="name"><?= t('name') ?> *</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   maxlength="100"
                                   autocomplete="name"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="email"><?= t('email') ?> *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   maxlength="150"
                                   autocomplete="email"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="company"><?= t('company') ?></label>
                            <input type="text"
                                   id="company"
                                   name="company"
                                   maxlength="150"
                                   autocomplete="organization">
                        </div>

                        <div class="form-group">
                            <label for="country"><?= t('country') ?> *</label>
                            <input type="text"
                                   id="country"
                                   name="country"
                                   maxlength="100"
                                   autocomplete="country-name"
                                   required>
                        </div>

                        <div class="form-group full-width">
                            <label for="service"><?= t('service') ?> *</label>

                            <select id="service" name="service" required>
                                <option value="">Select a service</option>
                                <option value="Software Development">Software Development</option>
                                <option value="Web Development">Web Development</option>
                                <option value="AI & Machine Learning">AI & Machine Learning</option>
                                <option value="Business Automation">Business Automation</option>
                                <option value="Digital Marketing">Digital Marketing</option>
                                <option value="Data Analytics">Data Analytics</option>
                                <option value="Cybersecurity">Cybersecurity</option>
                                <option value="Creative Branding">Creative Branding</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="message"><?= t('message') ?> *</label>

                            <textarea id="message"
                                      name="message"
                                      rows="6"
                                      maxlength="5000"
                                      required></textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-gold">
                        <?= t('submit') ?> →
                    </button>
                    

                </form>
                

            </div>
            <?php if (!empty($_SESSION['inquiry_error'])): ?>
                        <div class="form-error" role="alert">
                            <?= htmlspecialchars($_SESSION['inquiry_error']) ?>
                        </div>
                    <?php unset($_SESSION['inquiry_error']); ?>
                    <?php endif; ?>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>