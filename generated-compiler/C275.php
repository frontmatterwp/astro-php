<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C275 {
public static function f275($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
C9617::f9617($l0);
C9618::f9618($l0);
C21::f21(($l0 + 12) & 0xFFFFFFFF);
C286::f286(($l0 + 24) & 0xFFFFFFFF);
C293::f293(($l0 + 36) & 0xFFFFFFFF);
do {
$t0 = $l0 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C21::f21(($l0 + 108) & 0xFFFFFFFF);
} while (false);
C307::f307(($l0 + 48) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
