<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5993 {
public static function f5993($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
C5994::f5994(($l4 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l3 & 255;
if ($t1) { break 2; }
$t2 = $l4 + 32; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__astroCompiler_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 24; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
break 6;
} while (false);
do {
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = (((unpack('V', $__astroCompiler_M, $t9)[1]) === 4294967294)) ? (unpack('V', $__astroCompiler_M, $t8)[1]) : $l1;
$t10 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l5 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
break 2;
} while (false);
$t13 = $l5 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
} while (false);
$l6 = ((($l6 + $l2) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
C5972::f5972(($l4 + 36) & 0xFFFFFFFF, (($l6 < $l2)) ? 4294967295 : $l6);
C6028::f6028(($l4 + 36) & 0xFFFFFFFF, $l2, 0);
C6039::f6039(($l4 + 16) & 0xFFFFFFFF, $l5);
$t14 = $l4 + 16; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C6005::f6005(($l4 + 36) & 0xFFFFFFFF, $l5, ($l5 + (((unpack('V', $__astroCompiler_M, $t15)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t16 = $l4 + 44; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l4 + 32; $t18 = unpack('V', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 36; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l4 + 24; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$t22 = (($l3 & 255) === 0);
if ($t22) { break 2; }
} while (false);
$l5 = 0;
$l7 = (0 - $l3) & 0xFFFFFFFF;
do {
do {
$t23 = $l4 + 24; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 4294967295);
if ($t24) { break 1; }
$t25 = $l4 + 32; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 28; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
break 2;
} while (false);
$l6 = 4;
$t27 = $l4 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) !== 1);
if ($t28) { break 1; }
$l6 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = 1;
} while (false);
C6055::f6055(($l4 + 8) & 0xFFFFFFFF, $l2, $l6, $l5, 1155540);
$l8 = $l3 & 31;
$l9 = $l7 & 31;
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = ((unpack('V', $__astroCompiler_M, $t29)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l6 = 0;
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l3 = unpack('V', $__astroCompiler_M, $t30)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t31 = ($l5 === 0);
if ($t31) { break 3; }
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l7 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3; $t34 = (($l7 << ($l8 & 31)) & 0xFFFFFFFF) | $l6; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l6 = $l7 >> ($l9 & 31);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = $l4 + 44; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('V', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 36; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroCompiler_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
break 2;
} while (false);
do {
$t41 = ($l6 === 0);
if ($t41) { break 1; }
C6026::f6026(($l4 + 24) & 0xFFFFFFFF, $l6);
} while (false);
$t42 = $l4 + 32; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l0 + 8; $t44 = unpack('V', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 24; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
$t46 = $l0; $t47 = unpack('P', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = ($l2 === 0);
if ($t48) { break 2; }
} while (false);
C5983::f5983($l1);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
