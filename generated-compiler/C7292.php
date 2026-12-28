<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7292 {
public static function f7292($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 1; }
$l4 = ($l0 + 8) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t2 = $l0 + 984; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) < 2);
if ($t3) { break 1; }
C7316::f7316(($l2 + 72) & 0xFFFFFFFF, $l4, $l1);
$t4 = $l2 + 88; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = $l2 + 72; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
C7250::f7250(($l2 + 64) & 0xFFFFFFFF, $l4);
do {
do {
do {
$t6 = $l2 + 68; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 >= $l6);
if ($t7) { break 1; }
$t8 = $l2 + 64; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (((unpack('V', $__astroCompiler_M, $t8)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l6 + 8; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 2; }
$t12 = $l6 + 992; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l6 = (int)(((ord($__astroCompiler_M[$t12])) < 13));
break 3;
} while (false);
C11779::f11779($l5, $l6, 1197112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7271::f7271(($l2 + 56) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t13 = $l2 + 60; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = (int)(((unpack('V', $__astroCompiler_M, $t13)[1]) < 471));
} while (false);
do {
$t14 = $l5;
if ($t14) { break 1; }
$t15 = ($l6 === 0);
if ($t15) { break 2; }
$t16 = C7276::f7276($l4, 0, 1);
$l3 = $l3 | $t16;
break 2;
} while (false);
do {
do {
do {
$t17 = ($l6 === 0);
if ($t17) { break 1; }
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$t18 = ($l1 !== (($l8 & 0xFFFFFFFF)));
if ($t18) { break 3; }
C7250::f7250(($l2 + 48) & 0xFFFFFFFF, $l4);
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t19 = $l2 + 52; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l7 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = ($l6 >= $l7);
if ($t20) { break 2; }
do {
$t21 = $l2 + 48; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (((unpack('V', $__astroCompiler_M, $t21)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l7 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l7 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 0);
if ($t24) { break 1; }
$t25 = $l7 + 992; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) >= 13);
if ($t26) { break 4; }
break 2;
} while (false);
C7271::f7271(($l2 + 40) & 0xFFFFFFFF, ($l7 + 16) & 0xFFFFFFFF);
$t27 = $l2 + 44; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) > 470);
if ($t28) { break 3; }
} while (false);
$t29 = C7276::f7276($l4, $l6, $l5);
$l3 = $l3 | $t29;
break 2;
} while (false);
C11779::f11779($l6, $l7, 1197128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7316::f7316(($l2 + 72) & 0xFFFFFFFF, $l4, $l1);
$t30 = $l2 + 88; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
do {
do {
$t31 = $l2 + 72; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l5 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$t33 = ($l1 === $l6);
if ($t33) { break 2; }
} while (false);
C7253::f7253(($l2 + 8) & 0xFFFFFFFF, $l4);
do {
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l7 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l5 >= $l7);
if ($t35) { break 1; }
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C7254::f7254(((unpack('V', $__astroCompiler_M, $t36)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t38 = C7292::f7292($t37, ($l1 - $l6) & 0xFFFFFFFF);
$t39 = $t38;
if ($t39) { continue 3; }
break 4;
} while (false);
C11779::f11779($l5, $l7, 1197144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7252::f7252(($l2 + 32) & 0xFFFFFFFF, $l4);
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t40 = $l2 + 36; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l7 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = ($l6 >= $l7);
if ($t41) { break 4; }
$t42 = $l2 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = (((unpack('V', $__astroCompiler_M, $t42)[1]) + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$l8 = unpack('P', $__astroCompiler_M, $t43)[1];
C7253::f7253(($l2 + 24) & 0xFFFFFFFF, $l4);
$t44 = $l2 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l7 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = ($l6 >= $l7);
if ($t45) { break 5; }
$t46 = $l2 + 24; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = C7254::f7254(((unpack('V', $__astroCompiler_M, $t46)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t48 = C7292::f7292($t47, ($l8 & 0xFFFFFFFF));
$l6 = $t48;
C7253::f7253(($l2 + 16) & 0xFFFFFFFF, $l4);
$t49 = $l2 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l7 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = ($l5 >= $l7);
if ($t50) { break 3; }
$t51 = $l2 + 16; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = C7254::f7254(((unpack('V', $__astroCompiler_M, $t51)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t53 = C7292::f7292($t52, 0);
$t54 = $l6 | $t53;
if ($t54) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l3 & 1;
return $s0;
} while (false);
C11779::f11779($l5, $l7, 1197192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l6, $l7, 1197160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l6, $l7, 1197176);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
