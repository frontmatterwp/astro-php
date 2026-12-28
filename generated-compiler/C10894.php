<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10894 {
public static function f10894($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l0 === 0);
if ($t5) { break 1; }
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l3 = ord($__astroCompiler_M[$t6]);
$t7 = (((($l3 + 4294967265) & 0xFFFFFFFF) & 255) < 4);
if ($t7) { break 1; }
$t8 = (((($l3 + 4294967261) & 0xFFFFFFFF) & 255) >= 2);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = ($l0 === 1);
if ($t9) { break 1; }
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (((((ord($__astroCompiler_M[$t10])) + 4294967261) & 0xFFFFFFFF) & 255) < 2);
if ($t11) { break 2; }
} while (false);
$l0 = __mul32($l0, 28);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = (int)(($l0 === 0));
$t12 = ($l0 === 0);
if ($t12) { break 2; }
$l0 = ($l0 + 4294967268) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = ord($__astroCompiler_M[$t13]);
$l2 = ($l2 + 28) & 0xFFFFFFFF;
$t14 = ($l3 !== 30);
if ($t14) { continue 1; }
break;
}
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
