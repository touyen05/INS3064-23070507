<?php
/**
 * INS3064 - Homework 09: Robust Calculator
 * Student Name: Do To Uyen
 * Student ID: 23070507
 * Date: 2026-11-03
 */
error_reporting(E_ALL);
ini_set('display_errors', '0'); // Do not expose raw errors to visitors.
ini_set('log_errors', '1');
session_start();

class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

function escapeHtml($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function logCalculatorError(Throwable $error, string $rawInput): void {
    $safeInput = str_replace(["\r", "\n"], ' ', $rawInput);
    $ip = str_replace(["\r", "\n"], '', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
    $record = sprintf(
        '[%s] %s: %s | Input: "%s" | IP: %s%s',
        date('Y-m-d H:i:s'), get_class($error),
        str_replace(["\r", "\n"], ' ', $error->getMessage()),
        $safeInput, $ip, PHP_EOL
    );
    error_log($record, 3, __DIR__ . '/calculator_errors.log');
}

function formatResult(float $result, string $operator): string {
    if ($operator === '/') {
        return number_format($result, 4, '.', '');
    }
    if (floor($result) === $result && abs($result) < 1.0e15) {
        return number_format($result, 0, '.', '');
    }
    return (string)$result;
}

function calculate(float $a, float $b, string $operator): float {
    switch ($operator) {
        case '+': $result = $a + $b; break;
        case '-': $result = $a - $b; break;
        case '*': $result = $a * $b; break;
        case '/':
            if ($b == 0.0) throw new DivisionByZeroException('Cannot divide by zero. Enter a non-zero second number.');
            $result = $a / $b;
            break;
        case '%':
            if ($b == 0.0) throw new DivisionByZeroException('Cannot calculate modulo by zero. Enter a non-zero second number.');
            $result = fmod($a, $b);
            break;
        case '**': $result = $a ** $b; break;
        default: throw new InvalidOperatorException('Unsupported operator. Choose +, -, *, /, % or **.');
    }
    if (is_infinite($result) || is_nan($result)) {
        throw new OverflowException('The result exceeds the supported numeric range. Try smaller numbers.');
    }
    return (float)$result;
}

if (!isset($_SESSION['history']) || !is_array($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$aText = '';
$bText = '';
$operator = '+';
$message = '';
$messageType = '';
$expression = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = (string)($_POST['action'] ?? 'calculate');
    if ($action === 'clear') {
        $_SESSION['history'] = [];
        $message = 'Calculation history cleared.';
        $messageType = 'warning';
    } else {
        $aText = is_string($_POST['a'] ?? null) ? trim($_POST['a']) : '';
        $bText = is_string($_POST['b'] ?? null) ? trim($_POST['b']) : '';
        $operator = is_string($_POST['operator'] ?? null) ? $_POST['operator'] : '';
        $rawInput = "$aText $operator $bText";
        try {
            if ($aText === '' || $bText === '' || !is_numeric($aText) || !is_numeric($bText)) {
                throw new InvalidInputException('Please enter valid numeric values in both fields.');
            }
            if (!in_array($operator, ['+', '-', '*', '/', '%', '**'], true)) {
                throw new InvalidOperatorException('Unsupported operator. Choose +, -, *, /, % or **.');
            }
            $a = (float)$aText;
            $b = (float)$bText;
            if (!is_finite($a) || !is_finite($b)) {
                throw new OverflowException('One input exceeds the supported numeric range. Try smaller numbers.');
            }
            $result = calculate($a, $b, $operator);
            $formatted = formatResult($result, $operator);
            $expression = "$aText $operator $bText = $formatted";
            array_unshift($_SESSION['history'], [
                'expression' => "$aText $operator $bText",
                'result' => $formatted,
                'timestamp' => date('Y-m-d H:i:s')
            ]);
            $message = 'Calculation completed successfully.';
            $messageType = 'success';
        } catch (InvalidInputException $e) {
            $message = $e->getMessage(); $messageType = 'error';
            logCalculatorError($e, $rawInput);
        } catch (InvalidOperatorException $e) {
            $message = $e->getMessage(); $messageType = 'error';
            logCalculatorError($e, $rawInput);
        } catch (DivisionByZeroException $e) {
            $message = $e->getMessage(); $messageType = 'error';
            logCalculatorError($e, $rawInput);
        } catch (OverflowException $e) {
            $message = $e->getMessage(); $messageType = 'error';
            logCalculatorError($e, $rawInput);
        } catch (Throwable $e) {
            $message = 'An unexpected error occurred. Please check the values and retry.';
            $messageType = 'error';
            logCalculatorError($e, $rawInput);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>INS3064 | Robust Calculator</title>
<style>
:root{font-family:Arial,Helvetica,sans-serif;color:#1f2937;background:#f4f7fe}
*{box-sizing:border-box}body{margin:0;padding:40px 16px}.container{max-width:780px;margin:auto}
.card{background:white;border:1px solid #e4e9f4;border-radius:16px;padding:28px;box-shadow:0 6px 24px #1d2b5310;margin-bottom:20px}
h1{margin:0 0 8px;font-size:27px}h2{margin:0 0 18px;font-size:20px}.subtitle{color:#64748b;margin:0 0 24px}
.row{display:grid;grid-template-columns:1fr 1fr;gap:14px}.field{margin-bottom:18px}label{display:block;font-weight:600;font-size:14px;margin-bottom:8px}
input,select{width:100%;padding:12px 13px;border:1px solid #cbd5e1;border-radius:9px;background:#fff;color:#111827;font-size:15px}
input:focus,select:focus{outline:2px solid #c7d2fe;border-color:#6366f1}.buttons{display:flex;gap:10px;flex-wrap:wrap}
button{padding:12px 18px;border:0;border-radius:9px;font-size:14px;font-weight:700;cursor:pointer}.primary{background:#4f46e5;color:white}.secondary{background:#eef2ff;color:#4338ca}
.notice{padding:14px 16px;border-radius:9px;margin-top:19px;border:1px solid}.success{background:#ecfdf5;color:#065f46;border-color:#a7f3d0}.error{background:#fef2f2;color:#991b1b;border-color:#fecaca}.warning{background:#fffbeb;color:#92400e;border-color:#fde68a}
.result{margin-top:12px;font-size:18px;font-weight:700;word-break:break-word}table{width:100%;border-collapse:collapse;font-size:14px}th,td{padding:13px 10px;text-align:left;border-bottom:1px solid #e5e7eb;overflow-wrap:anywhere}th{background:#f8fafc}.muted{color:#64748b}.table-wrapper{overflow-x:auto}
@media(max-width:550px){body{padding:16px 10px}.card{padding:18px}.row{grid-template-columns:1fr}}
</style>
</head>
<body>
<main class="container">
  <section class="card">
    <h1>Robust Calculator</h1>
    <p class="subtitle">INS3064 - Homework 09 | Error Handling and Debugging</p>
    <form action="" method="POST">
      <input type="hidden" name="action" value="calculate">
      <div class="row">
        <div class="field"><label for="a">First Number</label><input id="a" type="text" name="a" value="<?= escapeHtml($aText) ?>" placeholder="e.g. 10"></div>
        <div class="field"><label for="b">Second Number</label><input id="b" type="text" name="b" value="<?= escapeHtml($bText) ?>" placeholder="e.g. 3"></div>
      </div>
      <div class="field"><label for="operator">Operator</label><select id="operator" name="operator">
        <?php foreach (['+'=>'+ (Addition)','-'=>'- (Subtraction)','*'=>'* (Multiplication)','/'=>'/ (Division)','%'=>'% (Modulo)','**'=>'** (Power)'] as $value=>$label): ?>
          <option value="<?= escapeHtml($value) ?>" <?= $operator === $value ? 'selected' : '' ?>><?= escapeHtml($label) ?></option>
        <?php endforeach; ?>
      </select></div>
      <div class="buttons"><button type="submit" class="primary">Calculate</button></div>
    </form>
    <form action="" method="POST" style="margin-top:10px"><input type="hidden" name="action" value="clear"><button type="submit" class="secondary">Clear History</button></form>
    <?php if ($message !== ''): ?>
      <div role="status" class="notice <?= escapeHtml($messageType) ?>"><?= escapeHtml($message) ?></div>
    <?php endif; ?>
    <?php if ($expression !== ''): ?><div class="result"><?= escapeHtml($expression) ?></div><?php endif; ?>
  </section>
  <section class="card">
    <h2>Calculation History</h2>
    <?php if (empty($_SESSION['history'])): ?><p class="muted">No calculations yet.</p>
    <?php else: ?><div class="table-wrapper"><table><thead><tr><th>Expression</th><th>Result</th><th>Timestamp</th></tr></thead><tbody>
      <?php foreach ($_SESSION['history'] as $item): ?><tr>
        <td><?= escapeHtml($item['expression']) ?></td><td><?= escapeHtml($item['result']) ?></td><td><?= escapeHtml($item['timestamp']) ?></td>
      </tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
  </section>
</main>
</body>
</html>
