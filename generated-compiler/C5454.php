<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5454 {
public static function f5454($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = $l0; $t2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) + 2) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
C5546::f5546($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t4 = $l3 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l4 === 0);
if ($t5) { break 1; }
C5405::f5405($l0, $l4);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = ((unpack('V', $__astroCompiler_M, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l5 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) !== 1);
if ($t11) { break 1; }
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0; $t14 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C5404::f5404($l0, ($l5 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t15 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l5 + 8; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l6 = ((((unpack('V', $__astroCompiler_M, $t15)[1]) + ((ord($__astroCompiler_M[$t16])) ? 3 : 1)) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t17 = $l0; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 16; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l7 = ord($__astroCompiler_M[$t19]);
$t20 = ($l7 === 255);
if ($t20) { break 2; }
do {
do {
do {
do {
$t21 = $l7;
if ($t21 === 0) { break 1; } elseif ($t21 === 1) { break 2; } elseif ($t21 === 2) { break 3; } elseif ($t21 === 3) { break 4; } else { break 1; }
} while (false);
$t22 = $l0; $t23 = ($l6 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 5;
} while (false);
$t24 = $l5 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C5456::f5456($l0, unpack('V', $__astroCompiler_M, $t24)[1]);
break 4;
} while (false);
$t25 = $l5 + 20; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
C5454::f5454($l0, unpack('V', $__astroCompiler_M, $t25)[1]);
break 3;
} while (false);
$t26 = $l5 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C5455::f5455($l0, unpack('V', $__astroCompiler_M, $t26)[1]);
break 2;
} while (false);
C5547::f5547($l0, ($l1 + 12) & 0xFFFFFFFF);
do {
$t27 = $l1 + 28; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l3 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = ($l3 === 0);
if ($t28) { break 1; }
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l0; $t31 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C5546::f5546($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
