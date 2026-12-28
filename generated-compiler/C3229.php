<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3229 {
public static function f3229($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C6169::f6169($l1);
$l4 = $t0;
$t1 = $l1 + 84; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 12; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = ((unpack('V', $__astroCompiler_M, $t2)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l1 + 98; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l7 = $l4 | (ord($__astroCompiler_M[$t3]));
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = 0;
$t5 = ($l6 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = (($l4 + 4) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]) + 41; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = C6174::f6174(ord($__astroCompiler_M[$t9]));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t12 = $l7 & 1;
if ($t12) { break 1; }
do {
$t13 = C2729::f2729(($l1 + 8) & 0xFFFFFFFF);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = (($l4 + 4) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = (unpack('V', $__astroCompiler_M, $t15)[1]) + 32; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (unpack('V', $__astroCompiler_M, $t16)[1]) + 44; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C5931::f5931(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t17)[1]) + 8) & 0xFFFFFFFF);
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l6 = __mul32((unpack('V', $__astroCompiler_M, $t18)[1]), 48);
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l6 === 0);
if ($t20) { break 3; }
$l6 = ($l6 + 4294967248) & 0xFFFFFFFF;
$l7 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 48) & 0xFFFFFFFF;
$t21 = C2729::f2729($l7);
$t22 = $t21;
if ($t22) { continue 1; }
break;
}
} while (false);
$l6 = ($l0 + 36) & 0xFFFFFFFF;
$t23 = (($l4 + 4) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (unpack('V', $__astroCompiler_M, $t23)[1]) + 32; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = (unpack('V', $__astroCompiler_M, $t24)[1]) + 44; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = C2970::f2970($l0, unpack('V', $__astroCompiler_M, $t25)[1], $l2);
$t27 = C2961::f2961(1096827, 17, 10, $t26, $l2);
$l5 = $t27;
do {
do {
$t28 = $l0 + 36; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l4 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l0 + 44; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ($l4 === (unpack('V', $__astroCompiler_M, $t29)[1]));
if ($t30) { break 1; }
$t31 = $l4 + 4; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4; $t34 = 15; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255);
$t35 = $l6; $t36 = ($l4 + 8) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 2;
} while (false);
C3023::f3023($l6, 15, $l5);
} while (false);
$l5 = 1;
} while (false);
C2951::f2951(($l0 + 24) & 0xFFFFFFFF, $l5);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
