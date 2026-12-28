<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4927 {
public static function f4927($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t0)[1], unpack('V', $__astroCompiler_M, $t1)[1]);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4768::f4768($l1, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], $l2);
do {
$t4 = $l0 + 46; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ((ord($__astroCompiler_M[$t4])) === 255);
if ($t5) { break 1; }
C4754::f4754($l1);
$t6 = $l0 + 46; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
C4885::f4885($l3, ord($__astroCompiler_M[$t6]));
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1]);
C4748::f4748($l1);
} while (false);
do {
$t9 = $l0 + 40; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) === 0);
if ($t10) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141613, 8);
C4748::f4748($l1);
} while (false);
do {
$t11 = $l0 + 43; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 0);
if ($t12) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141607, 6);
C4748::f4748($l1);
} while (false);
do {
$t13 = $l0 + 44; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1141621, 8);
C4748::f4748($l1);
} while (false);
$l4 = 1141504;
do {
do {
do {
$t15 = $l0 + 41; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ord($__astroCompiler_M[$t15]);
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 3; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 1; } else { break 3; }
} while (false);
$l4 = 1141507;
} while (false);
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, $l4, 3);
C4748::f4748($l1);
} while (false);
do {
$t17 = $l0 + 32; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 66; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$t19 = ((ord($__astroCompiler_M[$t18])) === 0);
if ($t19) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139770, 5);
C4748::f4748($l1);
$t20 = $l0 + 32; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
} while (false);
do {
$t21 = $l4 + 65; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) !== 1);
if ($t22) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 42);
} while (false);
do {
$t23 = $l0 + 42; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) === 0);
if ($t24) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 91);
} while (false);
C4917::f4917(($l0 + 24) & 0xFFFFFFFF, $l1, $l2);
do {
$t25 = $l0 + 42; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 0);
if ($t26) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 93);
} while (false);
do {
$t27 = $l0 + 45; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) === 0);
if ($t28) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 63);
} while (false);
do {
$t29 = $l0 + 32; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = (unpack('V', $__astroCompiler_M, $t29)[1]) + 36; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = ($l4 === 0);
if ($t31) { break 1; }
C4755::f4755($l4, $l1, $l2);
} while (false);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l5, 40);
do {
$t32 = $l0 + 32; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 40; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l6 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l6 === 0);
if ($t34) { break 1; }
C4817::f4817($l6, $l1, $l2);
do {
$t35 = $l0 + 32; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = (unpack('V', $__astroCompiler_M, $t35)[1]) + 44; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C6164::f6164(unpack('V', $__astroCompiler_M, $t36)[1]);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = $l0 + 32; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l4 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l4 + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = (unpack('V', $__astroCompiler_M, $t40)[1]) + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = ((unpack('V', $__astroCompiler_M, $t41)[1]) === 0);
if ($t42) { break 2; }
} while (false);
C4747::f4747($l5, 44);
C4748::f4748($l1);
$t43 = $l0 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
} while (false);
$t44 = $l4 + 44; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C4738::f4738(unpack('V', $__astroCompiler_M, $t44)[1], $l1, $l2);
C4747::f4747($l5, 41);
do {
$t45 = $l0 + 32; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l4 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l4 + 48; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 0);
if ($t47) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t48 = $l4 + 48; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t48)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$t49 = $l0 + 32; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
} while (false);
do {
do {
$t50 = $l4 + 52; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 0);
if ($t51) { break 1; }
C4748::f4748($l1);
$t52 = $l4 + 52; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C4758::f4758(unpack('V', $__astroCompiler_M, $t52)[1], $l1, $l2);
break 2;
} while (false);
C4799::f4799($l1);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
