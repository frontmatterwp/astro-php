<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8701 {
public static function f8701($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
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
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 5; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 7; } elseif ($t1 === 5) { break 8; } elseif ($t1 === 6) { break 3; } elseif ($t1 === 7) { break 4; } else { break 1; }
} while (false);
C8874::f8874($l0, $l2, 1204436, 4);
break 12;
} while (false);
C7413::f7413($l0, ($l1 + 4) & 0xFFFFFFFF, $l2);
break 11;
} while (false);
$t2 = $l1 + 1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ((ord($__astroCompiler_M[$t2])) + 4294967295) & 0xFFFFFFFF;
if ($t3 === 0) { break 7; } elseif ($t3 === 1) { break 8; } elseif ($t3 === 2) { break 6; } elseif ($t3 === 3) { break 9; } else { break 6; }
} while (false);
C8874::f8874($l0, $l2, 1205746, 7);
break 9;
} while (false);
$t4 = C8877::f8877(($l1 + 1) & 0xFFFFFFFF, $l2);
C8874::f8874($l0, $l2, 1207131, 11);
break 8;
} while (false);
$t5 = C8877::f8877(($l1 + 1) & 0xFFFFFFFF, $l2);
C8874::f8874($l0, $l2, 1207142, 11);
break 7;
} while (false);
$t6 = C8877::f8877(($l1 + 1) & 0xFFFFFFFF, $l2);
C8874::f8874($l0, $l2, 1207153, 11);
break 6;
} while (false);
C8874::f8874($l3, $l2, 1205760, 12);
do {
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l4 === 4294967294);
if ($t8) { break 1; }
$t9 = $l3 + 28; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 28; $t11 = unpack('V', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 20; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 20; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l3 + 12; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 12; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0 + 4; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 6;
} while (false);
C7413::f7413($l3, ($l1 + 4) & 0xFFFFFFFF, $l2);
do {
$t23 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l1 === 4294967294);
if ($t24) { break 1; }
$t25 = $l3 + 28; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l0 + 28; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 20; $t30 = unpack('P', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l0 + 12; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l3 + 4; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 4; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l0; $t38 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 6;
} while (false);
C8874::f8874($l0, $l2, 1205618, 1);
break 5;
} while (false);
C11753::f11753(1204335, 40, 1207200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C8874::f8874($l0, $l2, 1206377, 7);
break 3;
} while (false);
C8874::f8874($l0, $l2, 1207164, 22);
break 2;
} while (false);
C8874::f8874($l0, $l2, 1207186, 14);
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
