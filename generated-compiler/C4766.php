<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4766 {
public static function f4766($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 376; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 376; $t2 = ($l3 + 1) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l4 = ($l1 + 328) & 0xFFFFFFFF;
do {
do {
$t3 = $l1 + 328; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 336; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l5 === (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l5; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4; $t9 = ($l5 + 4) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
C4767::f4767($l4, $l3);
} while (false);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l3 = unpack('V', $__astroCompiler_M, $t10)[1];
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l6; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
C4768::f4768($l1, unpack('V', $__astroCompiler_M, $t11)[1], unpack('V', $__astroCompiler_M, $t12)[1], ord($__astroCompiler_M[$t14]));
C4754::f4754($l1);
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1]);
do {
$t17 = $l3 + 98; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) === 0);
if ($t18) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139802, 8);
} while (false);
do {
$t19 = $l3 + 97; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 1; }
C5201::f5201(($l1 + 160) & 0xFFFFFFFF, 1139810, 9);
} while (false);
$l0 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l0, 1139819, 5);
do {
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 0);
if ($t22) { break 1; }
C4769::f4769($l1);
C4770::f4770(($l3 + 24) & 0xFFFFFFFF, $l1, $l1);
$t23 = $l3 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l5 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l5 === 0);
if ($t24) { break 1; }
$t25 = $l6; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
C4755::f4755($l5, $l1, ord($__astroCompiler_M[$t25]));
} while (false);
do {
$t26 = $l3 + 56; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$t27 = ((ord($__astroCompiler_M[$t26])) === 255);
if ($t27) { break 1; }
C5201::f5201($l0, 1139824, 9);
C4759::f4759(($l3 + 56) & 0xFFFFFFFF, $l1, 19, 0);
$t28 = $l3 + 64; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l5 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l5 === 0);
if ($t29) { break 1; }
$t30 = $l6; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
C4771::f4771($l5, $l1, ord($__astroCompiler_M[$t30]));
} while (false);
do {
$t31 = $l3 + 72; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = ((unpack('V', $__astroCompiler_M, $t31)[1]) === 0);
if ($t32) { break 1; }
C5201::f5201($l0, 1139833, 12);
C5931::f5931($l2, ($l3 + 68) & 0xFFFFFFFF);
$t33 = $l2 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l7 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l7 === 0);
if ($t34) { break 1; }
$t35 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l0 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l0 === 0);
if ($t36) { break 1; }
$t37 = $l6; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l8 = ord($__astroCompiler_M[$t37]);
C4772::f4772($l0, $l1, $l8);
$l5 = ($l0 + 24) & 0xFFFFFFFF;
$l0 = ((__mul32($l7, 24)) + 4294967272) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t38 = ($l0 === 0);
if ($t38) { break 2; }
C4751::f4751($l1);
C4748::f4748($l1);
C4772::f4772($l5, $l1, $l8);
$l0 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
$t39 = $l3 + 84; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l6; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
C4773::f4773(unpack('V', $__astroCompiler_M, $t39)[1], $l1, ord($__astroCompiler_M[$t40]));
$t41 = $l1 + 400; $t42 = 0; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
do {
$t43 = $l1 + 328; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l0 = unpack('V', $__astroCompiler_M, $t43)[1];
$t44 = $l1 + 332; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ($l0 === (unpack('V', $__astroCompiler_M, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l4; $t47 = ($l0 + 4294967292) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
