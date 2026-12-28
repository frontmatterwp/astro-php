<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4453 {
public static function f4453($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('P', $__astroCompiler_M, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l3 = ((unpack('P', $__astroCompiler_M, $t1)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967136) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } else { break 1; }
} while (false);
$t3 = ($l4 === 108);
if ($t3) { break 2; }
} while (false);
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 7; }
C4082::f4082(($l2 + 48) & 0xFFFFFFFF, $l1);
$t5 = C3678::f3678($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t5;
$l1 = 0;
break 9;
} while (false);
C4316::f4316(($l2 + 32) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 36; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 32; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$l3 = ord($__astroCompiler_M[$t7]);
$t8 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 7; } elseif ($t8 === 2) { break 7; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 5; } else { break 7; }
} while (false);
C3646::f3646(($l2 + 48) & 0xFFFFFFFF, $l1);
$t9 = C3648::f3648($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t9;
$l1 = 1;
break 7;
} while (false);
$t10 = C4460::f4460(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
C3550::f3550(($l2 + 40) & 0xFFFFFFFF, $l1, $t10);
$t11 = $l2 + 44; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 40; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l1 = ord($__astroCompiler_M[$t12]);
break 6;
} while (false);
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = $l4 + 4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = C4461::f4461(unpack('V', $__astroCompiler_M, $t13)[1], unpack('V', $__astroCompiler_M, $t14)[1]);
C3550::f3550(($l2 + 24) & 0xFFFFFFFF, $l1, $t15);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l1 = ord($__astroCompiler_M[$t17]);
break 5;
} while (false);
$l1 = 2;
break 4;
} while (false);
$t18 = C6154::f6154($l4);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
$l1 = 3;
break 3;
} while (false);
$t20 = C4461::f4461(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
C3550::f3550($l2, $l1, $t20);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l4 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l1 = ord($__astroCompiler_M[$t22]);
break 2;
} while (false);
$t23 = $l2 + 52; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 48; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
C6306::f6306(($l2 + 16) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t27 = $l2 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l2 + 20; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C4460::f4460(unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1]);
C3550::f3550(($l2 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l2 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l4 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l2 + 8; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l1 = ord($__astroCompiler_M[$t31]);
} while (false);
$t32 = $l0; $t33 = $l1; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
