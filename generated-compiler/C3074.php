<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3074 {
public static function f3074($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = 0;
do {
$t0 = C6160::f6160($l1);
$l1 = $t0;
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = ($l5 === 15);
if ($t2) { break 1; }
$t3 = ($l5 !== 49);
if ($t3) { break 4; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l1 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = ($l5 === 7);
if ($t6) { break 3; }
$t7 = ($l5 !== 49);
if ($t7) { break 4; }
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l1 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = C1162::f1162(($l1 + 24) & 0xFFFFFFFF, 1101808);
$t10 = ($t9 === 0);
if ($t10) { break 4; }
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 7);
if ($t12) { break 4; }
$t13 = $l0 + 80; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l1 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C3072::f3072(unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1], $l2);
$l4 = $t15;
break 4;
} while (false);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l5 = unpack('V', $__astroCompiler_M, $t16)[1];
$l1 = ($l5 + 12) & 0xFFFFFFFF;
do {
do {
do {
$t17 = $l5 + 8; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l5 = ord($__astroCompiler_M[$t17]);
$t18 = ($l5 === 25);
if ($t18) { break 1; }
$t19 = ($l5 === 49);
if ($t19) { break 2; }
$t20 = ($l5 !== 7);
if ($t20) { break 6; }
$t21 = $l0 + 84; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = C3072::f3072(unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1], $l2);
$l4 = $t23;
break 6;
} while (false);
$t24 = $l1; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF);
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l1 === 0);
if ($t26) { break 5; }
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = ((unpack('V', $__astroCompiler_M, $t27)[1]) + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t28 = ($l5 === 0);
if ($t28) { break 5; }
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$t29 = $l5; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$l5 = ord($__astroCompiler_M[$t29]);
$t30 = ($l5 !== 49);
if ($t30) { break 2; }
} while (false);
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = ((unpack('V', $__astroCompiler_M, $t31)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t32 = ($l5 !== 7);
if ($t32) { break 2; }
$t33 = $l0 + 84; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C3072::f3072(unpack('V', $__astroCompiler_M, $t33)[1], unpack('V', $__astroCompiler_M, $t34)[1], $l2);
$l4 = $t35;
break 2;
} while (false);
$t36 = $l1 + 24; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l1 + 28; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = C2943::f2943(unpack('V', $__astroCompiler_M, $t36)[1], unpack('V', $__astroCompiler_M, $t37)[1]);
$t39 = (($t38 & 255) !== 255);
if ($t39) { break 1; }
$t40 = $l0 + 84; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l1 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = C3072::f3072(unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1], $l2);
$l4 = $t42;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
