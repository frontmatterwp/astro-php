<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3313 {
public static function f3313($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 + 4294967230) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } else { break 1; }
} while (false);
$t2 = ($l4 === 33);
if ($t2) { break 3; }
break 4;
} while (false);
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) !== 33);
if ($t5) { break 3; }
$l3 = ($l3 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
$t6 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 64);
if ($t8) { break 2; }
$l3 = ($l3 + 12) & 0xFFFFFFFF;
} while (false);
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 66; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 1; }
$t12 = $l4 + 65; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 1);
if ($t13) { break 1; }
$t14 = C6199::f6199($l4);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C2999::f2999($l0, unpack('V', $__astroCompiler_M, $t16)[1], $l2);
C1317::f1317(($l2 + 128) & 0xFFFFFFFF, $l1, 33, $t17);
return;
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
