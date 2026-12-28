<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4915 {
public static function f4915($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 19);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1]);
$l4 = 1141504;
do {
$t4 = $l0 + 28; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 4; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
$t6 = $l0 + 29; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 4; }
} while (false);
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$l4 = 0;
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 64);
if ($t9) { break 8; }
$t10 = $l0 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C4916::f4916(((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF, 1141520);
$t12 = $t11;
if ($t12) { break 4; }
$t13 = C6160::f6160($l5);
$l6 = $t13;
$t14 = $l6; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 7);
if ($t15) { break 5; }
break 8;
} while (false);
$l4 = 1141507;
} while (false);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, $l4, 3);
C4748::f4748($l1);
} while (false);
do {
$t16 = $l0 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l4 + 66; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) !== 1);
if ($t18) { break 1; }
C4754::f4754($l1);
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139770, 5);
C4748::f4748($l1);
$t19 = $l0 + 20; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
} while (false);
do {
$t20 = $l4 + 65; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) !== 1);
if ($t21) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 42);
} while (false);
$t22 = $l0 + 31; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23) { break 3; }
break 4;
} while (false);
$t24 = $l0 + 30; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l4 = ord($__astroCompiler_M[$t24]);
break 4;
} while (false);
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l6 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C4690::f4690($l3, $l1, unpack('V', $__astroCompiler_M, $t26)[1]);
$t27 = $l3; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l3 + 8; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = C4916::f4916(($l4 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$l4 = $t30;
break 3;
} while (false);
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 91);
} while (false);
C4917::f4917(($l0 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t31 = $l0 + 31; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 0);
if ($t32) { break 1; }
C4747::f4747(($l1 + 160) & 0xFFFFFFFF, 93);
} while (false);
do {
$t33 = $l0 + 20; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = (unpack('V', $__astroCompiler_M, $t33)[1]) + 36; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l4 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l4 === 0);
if ($t35) { break 1; }
C4755::f4755($l4, $l1, $l2);
} while (false);
$l5 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l5, 40);
do {
$t36 = $l0 + 20; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l4 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 40; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = ($l6 === 0);
if ($t38) { break 1; }
C4817::f4817($l6, $l1, $l2);
do {
$t39 = $l0 + 20; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = (unpack('V', $__astroCompiler_M, $t39)[1]) + 44; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = C6164::f6164(unpack('V', $__astroCompiler_M, $t40)[1]);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = $l0 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l4 + 44; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = (unpack('V', $__astroCompiler_M, $t44)[1]) + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = ((unpack('V', $__astroCompiler_M, $t45)[1]) === 0);
if ($t46) { break 2; }
} while (false);
C4747::f4747($l5, 44);
C4748::f4748($l1);
$t47 = $l0 + 20; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l4 = unpack('V', $__astroCompiler_M, $t47)[1];
} while (false);
$t48 = $l4 + 44; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C4738::f4738(unpack('V', $__astroCompiler_M, $t48)[1], $l1, $l2);
C4747::f4747($l5, 41);
do {
$t49 = $l0 + 20; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l4 + 48; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = ((unpack('V', $__astroCompiler_M, $t50)[1]) === 0);
if ($t51) { break 1; }
C4756::f4756($l1);
C4748::f4748($l1);
$t52 = $l4 + 48; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
C4757::f4757(((unpack('V', $__astroCompiler_M, $t52)[1]) + 8) & 0xFFFFFFFF, $l1, $l2);
$t53 = $l0 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l4 = unpack('V', $__astroCompiler_M, $t53)[1];
} while (false);
$t54 = $l4 + 52; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = ((unpack('V', $__astroCompiler_M, $t54)[1]) === 0);
if ($t55) { break 2; }
C4748::f4748($l1);
$t56 = $l4 + 52; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C4758::f4758(unpack('V', $__astroCompiler_M, $t56)[1], $l1, $l2);
break 2;
} while (false);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t57 = $l0 + 31; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = ord($__astroCompiler_M[$t57]);
if ($t58) { break 1; }
$l7 = 0;
do {
$t59 = C786::f786($l6);
$l0 = $t59;
$t60 = ($l0 === 0);
if ($t60) { break 1; }
$t61 = $l0; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) !== 2);
if ($t62) { break 1; }
$t63 = $l0 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$t64 = (unpack('V', $__astroCompiler_M, $t63)[1]) + 8; if ($t64 < 0 || $t64 + 8 > $__astroCompiler_N) __oob($t64);
$l8 = unpack('e', $__astroCompiler_M, $t64)[1];
$l7 = ((int)(($l8 == (INF)))) | ((int)(((unpack('q', pack('e', $l8))[1]) < 0)));
} while (false);
$t65 = $l4 & 1;
if ($t65) { break 4; }
$t66 = $l7;
if ($t66) { break 2; }
C4917::f4917($l6, $l1, $l2);
break 3;
} while (false);
$t67 = $l4 & 1;
if ($t67) { break 3; }
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C4747::f4747($l0, 91);
C4917::f4917($l6, $l1, $l2);
C4747::f4747($l0, 93);
} while (false);
C4756::f4756($l1);
C4748::f4748($l1);
} while (false);
C4759::f4759($l5, $l1, 1, 0);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
