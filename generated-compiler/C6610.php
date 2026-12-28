<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6610 {
public static function f6610($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$t6 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l6 = ord($__astroCompiler_M[$t6]);
do {
do {
$t7 = $l5; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 255);
if ($t8) { break 1; }
$t9 = (($l6 & 255) === 255);
if ($t9) { break 5; }
$t10 = C6276::f6276($l5, $l4);
$t11 = $t10;
if ($t11) { break 2; }
break 5;
} while (false);
$t12 = (($l6 & 255) !== 255);
if ($t12) { break 4; }
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = C6275::f6275(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l2 = $t13;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
