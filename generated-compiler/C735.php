<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C735 {
public static function f735($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 1;
do {
$t0 = C10094::f10094($l1, 91);
$t1 = $t0;
if ($t1) { break 1; }
$l3 = 1;
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
do {
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
$t6 = C245::f245(($l0 + 4) & 0xFFFFFFFF, $l1);
$t7 = $t6;
if ($t7) { break 3; }
$t8 = C10094::f10094($l1, 124);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
$t10 = C7378::f7378($l1, 1082965, 2);
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$t12 = C245::f245(($l0 + 32) & 0xFFFFFFFF, $l1);
$t13 = $t12;
if ($t13) { break 1; }
do {
$t14 = $l0 + 20; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 1);
if ($t15) { break 1; }
$t16 = $l0 + 21; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 15; $t18 = ord($__astroCompiler_M[$t16]); if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = $l0 + 22; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l3 = ord($__astroCompiler_M[$t19]);
do {
$t20 = C246::f246(($l2 + 15) & 0xFFFFFFFF, $l1);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = C733::f733(($l0 + 24) & 0xFFFFFFFF, $l1);
$t23 = $t22;
if ($t23) { break 1; }
do {
do {
$t24 = $l3;
if ($t24 === 0) { break 2; } elseif ($t24 === 1) { break 1; } elseif ($t24 === 2) { break 4; } elseif ($t24 === 3) { break 4; } else { break 2; }
} while (false);
$t25 = C7378::f7378($l1, 1080182, 2);
$t26 = $t25;
if ($t26) { break 2; }
break 3;
} while (false);
$t27 = C7378::f7378($l1, 1080180, 2);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
} while (false);
$l3 = 1;
break 2;
} while (false);
$t29 = C10094::f10094($l1, 93);
$l3 = $t29;
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
