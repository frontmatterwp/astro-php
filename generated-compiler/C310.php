<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C310 {
public static function f310($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
C263::f263(($l0 + 92) & 0xFFFFFFFF);
C287::f287($l0);
C140::f140(($l0 + 36) & 0xFFFFFFFF);
C287::f287(($l0 + 12) & 0xFFFFFFFF);
C285::f285(($l0 + 24) & 0xFFFFFFFF);
do {
$t0 = $l0 + 88; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 84; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C157::f157(unpack('V', $__astroCompiler_M, $t2)[1], 4, __mul32($l1, 24));
} while (false);
C262::f262(($l0 + 48) & 0xFFFFFFFF);
do {
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = ((unpack('V', $__astroCompiler_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
C303::f303(($l0 + 60) & 0xFFFFFFFF);
} while (false);
C140::f140(($l0 + 72) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
