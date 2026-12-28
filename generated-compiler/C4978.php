<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4978 {
public static function f4978($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
C4833::f4833($l1, unpack('V', $__astroCompiler_M, $t0)[1]);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C4746::f4746($l1, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
C4745::f4745($l1);
C4754::f4754($l1);
$l4 = ($l1 + 160) & 0xFFFFFFFF;
C5201::f5201($l4, 1139849, 6);
do {
$t3 = $l0 + 65; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 1);
if ($t4) { break 1; }
C5201::f5201($l4, 1142261, 5);
} while (false);
do {
$t5 = $l0 + 64; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = ($l5 === 2);
if ($t6) { break 1; }
C4769::f4769($l1);
$l5 = $l5 & 1;
C5201::f5201($l4, ($l5) ? 1140809 : 1140803, ($l5) ? 5 : 6);
} while (false);
do {
do {
do {
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 1; }
do {
do {
$t9 = $l0 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 1; }
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t11 = $l3 + 28; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l6 = ((unpack('V', $__astroCompiler_M, $t11)[1]) << (3 & 31)) & 0xFFFFFFFF;
$l7 = 0;
$t12 = $l3 + 24; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = unpack('V', $__astroCompiler_M, $t12)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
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
do {
$t13 = ($l6 === 0);
if ($t13) { break 1; }
$t14 = $l5; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ord($__astroCompiler_M[$t14]);
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } elseif ($t15 === 2) { break 4; } else { break 2; }
} while (false);
$t16 = (($l7 & 1) === 0);
if ($t16) { break 13; }
C4748::f4748($l1);
C4747::f4747($l4, 125);
C4748::f4748($l1);
break 13;
} while (false);
do {
$t17 = $l7 & 1;
if ($t17) { break 1; }
$t18 = ($l8 === 0);
if ($t18) { break 8; }
C4751::f4751($l1);
break 8;
} while (false);
C4751::f4751($l1);
break 8;
} while (false);
$t19 = $l7 & 1;
if ($t19) { break 2; }
do {
$t20 = $l8;
if ($t20) { break 1; }
C4769::f4769($l1);
break 6;
} while (false);
C4751::f4751($l1);
C4748::f4748($l1);
break 5;
} while (false);
$t21 = $l7 & 1;
if ($t21) { break 2; }
do {
$t22 = ($l8 === 0);
if ($t22) { break 1; }
C4751::f4751($l1);
} while (false);
C4748::f4748($l1);
break 3;
} while (false);
C4748::f4748($l1);
C5201::f5201($l4, 1142266, 2);
break 3;
} while (false);
C4748::f4748($l1);
C5201::f5201($l4, 1142266, 2);
} while (false);
C4747::f4747($l4, 42);
C4748::f4748($l1);
C5201::f5201($l4, 1142018, 3);
$t23 = (($l5 + 4) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C4770::f4770(((unpack('V', $__astroCompiler_M, $t23)[1]) + 8) & 0xFFFFFFFF, $l1, $l1);
C4769::f4769($l1);
$l7 = 0;
break 4;
} while (false);
$t24 = (($l5 + 4) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C4770::f4770(((unpack('V', $__astroCompiler_M, $t24)[1]) + 8) & 0xFFFFFFFF, $l1, $l1);
$l7 = 0;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ($l8 !== (((unpack('V', $__astroCompiler_M, $t25)[1]) + 4294967295) & 0xFFFFFFFF));
if ($t26) { break 3; }
C4769::f4769($l1);
break 3;
} while (false);
C4748::f4748($l1);
C4747::f4747($l4, 123);
} while (false);
C4748::f4748($l1);
do {
$l7 = ($l5 + 4) & 0xFFFFFFFF;
$t27 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l9 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l9 + 76; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) !== 1);
if ($t29) { break 1; }
C5201::f5201($l4, 1142001, 5);
$t30 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l9 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
C5058::f5058(($l9 + 8) & 0xFFFFFFFF, $l1, $l2);
$t31 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C4876::f4876(($l3 + 16) & 0xFFFFFFFF, $l1, ((unpack('V', $__astroCompiler_M, $t31)[1]) + 44) & 0xFFFFFFFF);
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 32; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C4889::f4889(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t35)[1]) + 8) & 0xFFFFFFFF, $l1);
$t36 = $l3 + 8; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
$t37 = $l3 + 40; $t38 = unpack('P', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
do {
$t39 = C5055::f5055(($l3 + 40) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
C5201::f5201($l4, 1139879, 4);
$t41 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C4770::f4770(((unpack('V', $__astroCompiler_M, $t41)[1]) + 44) & 0xFFFFFFFF, $l1, $l1);
} while (false);
$l7 = 1;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C4748::f4748($l1);
C5201::f5201($l4, 1141644, 2);
C4748::f4748($l1);
C5201::f5201($l4, 1142021, 4);
C4748::f4748($l1);
C4747::f4747($l4, 34);
$t42 = $l0 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 36; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C5201::f5201($l4, unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1]);
C4747::f4747($l4, 34);
$t44 = $l0 + 56; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = ((unpack('V', $__astroCompiler_M, $t44)[1]) === 0);
if ($t45) { break 4; }
$l5 = ($l0 + 56) & 0xFFFFFFFF;
C4769::f4769($l1);
break 3;
} while (false);
C5201::f5201($l4, 1142021, 4);
} while (false);
C4748::f4748($l1);
C4887::f4887($l1, ($l0 + 24) & 0xFFFFFFFF, 0);
$t46 = $l0 + 56; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = ((unpack('V', $__astroCompiler_M, $t46)[1]) === 0);
if ($t47) { break 2; }
$l5 = ($l0 + 56) & 0xFFFFFFFF;
C4748::f4748($l1);
} while (false);
$t48 = $l5; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C5059::f5059(unpack('V', $__astroCompiler_M, $t48)[1], $l1, $l2);
} while (false);
C4880::f4880($l1);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
