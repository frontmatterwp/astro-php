<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3865 {
public static function f3865($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = C3776::f3776($l0);
$l1 = 126;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroCompiler_M, $t2)[1]));
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l2 = ord($__astroCompiler_M[$t4]);
$t5 = ($l2 === 46);
if ($t5) { break 1; }
$t6 = ($l2 !== 63);
if ($t6) { break 3; }
$t7 = C3776::f3776($l0);
$l1 = 127;
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l3 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ($l3 === (unpack('V', $__astroCompiler_M, $t9)[1]));
if ($t10) { break 3; }
$l2 = 128;
$t11 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 61);
if ($t12) { break 2; }
break 3;
} while (false);
$l2 = 129;
$t13 = C3866::f3866(($l0 + 48) & 0xFFFFFFFF);
$l3 = $t13;
$t14 = (($l3 & 1) === 0);
if ($t14) { break 1; }
$t15 = (((((($l3 & 16711680) >> (16 & 31)) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t15) { break 2; }
} while (false);
$t16 = C3776::f3776($l0);
$l1 = $l2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
