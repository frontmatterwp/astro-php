<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5865 {
public static function f5865($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = (ord($__astroCompiler_M[$t0])) & 1;
if ($t1) { break 1; }
$t2 = $l0 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = C5866::f5866($l1);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = C5663::f5663(($l0 + 8) & 0xFFFFFFFF);
C5664::f5664(($l2 + 8) & 0xFFFFFFFF, ($l1 + 120) & 0xFFFFFFFF, $t6);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l3 < 2);
if ($t8) { break 1; }
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = ((unpack('V', $__astroCompiler_M, $t9)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l4 + 4294967276) & 0xFFFFFFFF;
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (ord($__astroCompiler_M[$t10])) & 2;
if ($t11) { break 1; }
$t12 = C5794::f5794($l1);
$l5 = $t12;
do {
$t13 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = (((ord($__astroCompiler_M[$t13])) & 33) === 0);
if ($t14) { break 1; }
$t15 = $l5 & 20;
if ($t15) { break 2; }
$t16 = $l1 + 116; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = C7115::f7115(unpack('V', $__astroCompiler_M, $t16)[1]);
$l3 = $t17;
$t18 = (($l5 & 2) === 0);
if ($t18) { break 1; }
$t19 = ($l3 === 0);
if ($t19) { break 2; }
} while (false);
do {
$t20 = $l5 & 1;
if ($t20) { break 1; }
$t21 = $l0 + 66; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 1);
if ($t22) { break 1; }
$t23 = $l0 + 65; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ord($__astroCompiler_M[$t23]);
if ($t24) { break 1; }
$t25 = (($l4 + 4294967264) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C5690::f5690($l2, ($l1 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t25)[1]);
$t26 = $l2; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) !== 68);
if ($t27) { break 1; }
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l3 === 0);
if ($t29) { break 1; }
$t30 = $l3 + 66; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ord($__astroCompiler_M[$t30]);
if ($t31) { break 1; }
$t32 = $l3 + 65; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ((ord($__astroCompiler_M[$t32])) === 0);
if ($t33) { break 2; }
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 20; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = (($l4 + 4294967268) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = (($l4 + 4294967272) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l0 + 12; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = C5647::f5647(unpack('V', $__astroCompiler_M, $t34)[1], unpack('V', $__astroCompiler_M, $t35)[1], unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1], unpack('V', $__astroCompiler_M, $t38)[1], unpack('V', $__astroCompiler_M, $t39)[1]);
C5648::f5648($l1, $t40);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
