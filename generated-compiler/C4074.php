<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4074 {
public static function f4074($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 176) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C4116::f4116($l1);
$l3 = $t0;
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('P', $__astroCompiler_M, $t1)[1];
do {
do {
do {
do {
$t2 = $l3;
if ($t2) { break 1; }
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
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l4 = ((unpack('P', $__astroCompiler_M, $t3)[1]) & 0xFFFFFFFF);
$l3 = $l4 & 255;
$t4 = ($l3 + 4294967272) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 15; } elseif ($t4 === 2) { break 15; } elseif ($t4 === 3) { break 3; } elseif ($t4 === 4) { break 15; } elseif ($t4 === 5) { break 4; } elseif ($t4 === 6) { break 15; } elseif ($t4 === 7) { break 5; } else { break 1; }
} while (false);
do {
$t5 = ($l3 + 4294967188) & 0xFFFFFFFF;
if ($t5 === 0) { break 6; } elseif ($t5 === 1) { break 7; } elseif ($t5 === 2) { break 8; } elseif ($t5 === 3) { break 15; } elseif ($t5 === 4) { break 15; } elseif ($t5 === 5) { break 15; } elseif ($t5 === 6) { break 15; } elseif ($t5 === 7) { break 15; } elseif ($t5 === 8) { break 15; } elseif ($t5 === 9) { break 12; } else { break 1; }
} while (false);
do {
$t6 = ($l3 + 4294967134) & 0xFFFFFFFF;
if ($t6 === 0) { break 10; } elseif ($t6 === 1) { break 10; } elseif ($t6 === 2) { break 15; } elseif ($t6 === 3) { break 15; } elseif ($t6 === 4) { break 15; } elseif ($t6 === 5) { break 15; } elseif ($t6 === 6) { break 11; } else { break 1; }
} while (false);
$t7 = ((($l3 + 4294967155) & 0xFFFFFFFF) < 2);
if ($t7) { break 8; }
do {
do {
$t8 = ($l3 === 4);
if ($t8) { break 1; }
$t9 = ($l3 === 9);
if ($t9) { break 2; }
break 16;
} while (false);
C4117::f4117(($l2 + 32) & 0xFFFFFFFF, $l1);
$l3 = 7;
$t10 = $l2 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
break 16;
} while (false);
$t11 = $l2 + 156; $t12 = 0; if ($t11 < 0 || $t11 + 2 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255);
$t13 = $l2 + 140; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 132; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 124; $t18 = 4; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l1 + 544; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 136; $t21 = unpack('V', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C4118::f4118(($l2 + 40) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), ($l2 + 140) & 0xFFFFFFFF, ($l2 + 124) & 0xFFFFFFFF);
$t22 = $l2 + 44; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$l3 = 17;
break 15;
} while (false);
C4119::f4119(($l2 + 48) & 0xFFFFFFFF, $l1);
$t23 = $l2 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l3 = ord($__astroCompiler_M[$t24]);
break 14;
} while (false);
C4072::f4072(($l2 + 56) & 0xFFFFFFFF, $l1);
$t25 = $l2 + 60; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 56; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$l3 = ord($__astroCompiler_M[$t26]);
break 13;
} while (false);
C4049::f4049(($l2 + 64) & 0xFFFFFFFF, $l1);
$l3 = 9;
$t27 = $l2 + 68; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
break 12;
} while (false);
C4087::f4087(($l2 + 72) & 0xFFFFFFFF, $l1);
$l3 = 27;
$t28 = $l2 + 76; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l1 = unpack('V', $__astroCompiler_M, $t28)[1];
break 11;
} while (false);
C4089::f4089(($l2 + 80) & 0xFFFFFFFF, $l1);
$l3 = 10;
$t29 = $l2 + 84; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
break 10;
} while (false);
$l3 = 23;
$t30 = C4120::f4120($l1);
$l1 = $t30;
break 9;
} while (false);
C4121::f4121(($l2 + 88) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 92; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l1 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l2 + 88; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$l3 = ord($__astroCompiler_M[$t32]);
break 8;
} while (false);
C4070::f4070(($l2 + 140) & 0xFFFFFFFF, $l1);
do {
do {
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l3 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = $l3 + 16; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l1 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = ($l1 < 36);
if ($t36) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t37 = $l3; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = ($l1 < (unpack('V', $__astroCompiler_M, $t37)[1]));
if ($t38) { break 1; }
$t39 = $l3 + 16; $t40 = $l1; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
$t41 = C7214::f7214($l4, 4, 36);
$l1 = $t41;
$t42 = ($l1 === 0);
if ($t42) { break 6; }
} while (false);
__copy($__astroCompiler_M, $l1, ($l2 + 140) & 0xFFFFFFFF, 36);
$l3 = 4;
break 7;
} while (false);
C4122::f4122(($l2 + 104) & 0xFFFFFFFF, $l1, 0);
$l3 = 6;
$t43 = $l2 + 108; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l1 = unpack('V', $__astroCompiler_M, $t43)[1];
break 6;
} while (false);
C4123::f4123(($l2 + 112) & 0xFFFFFFFF, $l1);
$t44 = $l2 + 116; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$l1 = unpack('V', $__astroCompiler_M, $t44)[1];
$t45 = $l2 + 112; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l3 = ord($__astroCompiler_M[$t45]);
break 5;
} while (false);
$t46 = $l1 + 359; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$t47 = ((ord($__astroCompiler_M[$t46])) === 0);
if ($t47) { break 3; }
C4124::f4124(($l2 + 96) & 0xFFFFFFFF, $l1);
$l3 = 39;
$t48 = $l2 + 100; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l1 = unpack('V', $__astroCompiler_M, $t48)[1];
break 4;
} while (false);
$t49 = C3601::f3601($l1, 39);
C4125::f4125(($l2 + 8) & 0xFFFFFFFF, $l1, ($l5 & 0xFFFFFFFF), $t49);
$l3 = 19;
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l1 = unpack('V', $__astroCompiler_M, $t50)[1];
break 3;
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t51 = C4126::f4126($l4);
$t52 = $t51;
if ($t52) { break 1; }
C4117::f4117(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 7;
$t53 = $l2 + 28; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l1 = unpack('V', $__astroCompiler_M, $t53)[1];
break 2;
} while (false);
C4115::f4115(($l2 + 16) & 0xFFFFFFFF, $l1);
$t54 = $l2 + 20; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l1 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$l3 = ord($__astroCompiler_M[$t55]);
} while (false);
$t56 = $l0; $t57 = $l3; if ($t56 < 0 || $t56 + 1 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255);
$t58 = $l0 + 4; $t59 = $l1; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 176) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
