<?php
/**
 * Contact form handling: checks the input and e-mails it to "form_to"
 * from config.php. Used by contact.php.
 */

/** Form values as trimmed strings. */
function contact_values(array $input): array
{
    $values = [];
    foreach (['name', 'email', 'company', 'budget', 'project'] as $field) {
        $value = $input[$field] ?? '';
        $values[$field] = is_string($value) ? trim($value) : '';
    }

    return $values;
}

/** Returns an error message, or null when everything is fine. */
function contact_error(array $values): ?string
{
    return match (true) {
        $values['name'] === '' || $values['project'] === '' => 'Please fill in your name and a few words about the project.',
        !filter_var($values['email'], FILTER_VALIDATE_EMAIL) => 'Please enter a valid email address.',
        mb_strlen(implode('', $values)) > 10000 => 'That message is a little too long. Please shorten it.',
        default => null,
    };
}

function contact_send(array $values): bool
{
    // Line breaks in a header would let a visitor add their own headers.
    $oneLine = fn (string $text) => preg_replace('/[\r\n]+/', ' ', $text);

    $body = implode("\n", [
        'Name: ' . $oneLine($values['name']),
        'Email: ' . $values['email'],
        'Company: ' . ($oneLine($values['company']) ?: '—'),
        'Package: ' . (in_array($values['budget'], data('contact')['budgets'], true) ? $values['budget'] : '—'),
        '',
        $values['project'],
    ]);

    return @mail(
        site('form_to'),
        mb_encode_mimeheader('New project inquiry from ' . $oneLine($values['name']), 'UTF-8'),
        $body,
        [
            'From'         => site('form_from'),
            'Reply-To'     => $values['email'],
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]
    );
}
