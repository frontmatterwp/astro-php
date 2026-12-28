<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3876 {
public static function f3876($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
do {
do {
$t0 = C3791::f3791(($l0 + 48) & 0xFFFFFFFF);
$l2 = $t0;
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
do {
$t2 = ($l2 !== 65533);
if ($t2) { break 1; }
$t3 = C4515::f4515($l0);
$l0 = 0;
break 5;
} while (false);
$t4 = C4474::f4474($l2);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = C4518::f4518($l2);
$t7 = $t6;
if ($t7) { break 3; }
do {
$t8 = (($l2 & 2097150) === 8232);
if ($t8) { break 1; }
$t9 = C4519::f4519($l0, $l2);
$l0 = 1;
break 5;
} while (false);
$t10 = C4520::f4520($l0, $l0);
$l0 = 2;
break 4;
} while (false);
C11809::f11809(1116860);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = C3776::f3776($l0);
C4473::f4473(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
$l0 = 4;
break 2;
} while (false);
$t13 = C4521::f4521($l0, $l0);
$l0 = 2;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
