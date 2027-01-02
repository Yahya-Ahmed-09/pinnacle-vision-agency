<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/contact-form.php';

session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));

$values = contact_values($_POST);
$error  = null;

// Quote buttons on the package cards link here with ?service=…&package=…:
// prefill the form so the visitor does not have to type the package again.
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    && is_string($_GET['service'] ?? null) && is_string($_GET['package'] ?? null)) {
    foreach (data('services')['packages'] as $group) {
        if ($group['service'] !== $_GET['service']) {
            continue;
        }
        foreach ($group['plans'] as $plan) {
            if ($plan['name'] === $_GET['package']) {
                $values['budget']  = $plan['name'];
                $values['project'] = "Hi, I'd like a quote for the {$group['service']} {$plan['name']} package ({$plan['price']}).\n\n";
            }
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        $error = 'Your session has expired. Please send the form again.';
    } elseif (!empty($_POST['website'])) {
        // Hidden field that only bots fill in: pretend it worked.
        $_SESSION['sent'] = true;
    } else {
        $error = contact_error($values);
        if ($error === null) {
            if (contact_send($values)) {
                $_SESSION['sent'] = true;
            } else {
                $error = 'Sorry, the message could not be sent. Please write to ' . site('email') . '.';
            }
        }
    }

    if ($error === null) {
        header('Location: contact.php#form', true, 303);
        exit;
    }
}

$sent = !empty($_SESSION['sent']);
unset($_SESSION['sent']);

$page    = data('contact');
$current = 'contact.php';
require __DIR__ . '/includes/header.php';
?>
<section class="section contact-intro">
    <div class="container">
        <p class="label muted"><?= e($page['label']) ?></p>
        <h1 class="display" data-split><?= split_words($page['intro']) ?></h1>
<?php partial('scramble-email', ['accent' => true]) ?>
    </div>
</section>

<section class="section section-follow contact-main" id="form">
    <div class="container contact-grid">
        <form class="contact-form" method="post" action="contact.php#form">
            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
            <input class="form-trap" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="form-row">
                <label><span class="label muted">Name</span>
                    <input type="text" name="name" placeholder="Your name" autocomplete="name" required value="<?= e($values['name']) ?>"></label>
                <label><span class="label muted">Email</span>
                    <input type="email" name="email" placeholder="you@company.com" autocomplete="email" required value="<?= e($values['email']) ?>"></label>
            </div>
            <div class="form-row">
                <label><span class="label muted">Company</span>
                    <input type="text" name="company" placeholder="Company name" autocomplete="organization" value="<?= e($values['company']) ?>"></label>
                <label><span class="label muted">Package</span>
                    <select name="budget">
                        <option value="">Select a package</option>
<?php foreach ($page['budgets'] as $budget): ?>
                        <option<?= $values['budget'] === $budget ? ' selected' : '' ?>><?= e($budget) ?></option>
<?php endforeach ?>
                    </select></label>
            </div>
            <label><span class="label muted">Project</span>
                <textarea name="project" placeholder="Tell us the service you need, your timeline and what success looks like." required><?= e($values['project']) ?></textarea></label>
            <button class="submit" type="submit">
                <span><?= e($page['button']) ?></span>
                <span class="button-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M13 5l7 7-7 7"/></svg></span>
            </button>
<?php if ($sent): ?>
            <p class="form-note" role="status"><?= e($page['sent']) ?></p>
<?php elseif ($error): ?>
            <p class="form-note accent" role="alert"><?= e($error) ?></p>
<?php endif ?>
        </form>

        <div class="contact-info">
            <div>
                <p class="label muted"><?= e($page['info']['business']) ?></p>
                <p class="lead"><a class="text-link" href="mailto:<?= e(site('email')) ?>"><?= e(site('email')) ?></a></p>
                <p class="lead"><a class="text-link" href="tel:<?= preg_replace('/[^+\d]/', '', site('phone')) ?>"><?= e(site('phone')) ?></a></p>
            </div>
            <div>
                <p class="label muted"><?= e($page['info']['studio']) ?></p>
<?php foreach (site('address') as $line): ?>
                <p class="lead"><?= e($line) ?></p>
<?php endforeach ?>
            </div>
            <div>
                <p class="label muted"><?= e($page['info']['press']) ?></p>
<?php foreach (['email_press', 'email_jobs'] as $key): ?>
                <p class="lead"><a class="text-link" href="mailto:<?= e(site($key)) ?>"><?= e(site($key)) ?></a></p>
<?php endforeach ?>
            </div>
            <div class="contact-image"><?= image($page['image'], '', '(min-width: 1200px) 40vw, 100vw') ?></div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php' ?>
