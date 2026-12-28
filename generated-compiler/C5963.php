<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5963 {
public static function f5963($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C5931::f5931(($l1 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
do {
do {
$t5 = $l0; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = ((($l4 + 4294967291) & 0xFFFFFFFF) < 2);
if ($t7) { break 4; }
$t8 = ($l4 === 23);
if ($t8) { break 2; }
$t9 = ($l4 !== 10);
if ($t9) { break 3; }
break 4;
} while (false);
do {
do {
do {
do {
$t10 = ($l4 + 4294967291) & 0xFFFFFFFF;
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 2; } else { break 1; }
} while (false);
$t11 = ($l4 + 4294967232) & 0xFFFFFFFF;
if ($t11 === 0) { break 2; } elseif ($t11 === 1) { break 6; } else { break 5; }
} while (false);
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
C6134::f6134($l1, unpack('V', $__astroCompiler_M, $t12)[1]);
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l4 === 0);
if ($t14) { break 5; }
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l3 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = C716::f716($l4, $l3, 1154484, 8);
$t17 = $t16;
if ($t17) { break 4; }
$t18 = C716::f716($l4, $l3, 1154492, 7);
$t19 = ($t18 === 0);
if ($t19) { break 5; }
break 4;
} while (false);
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l3 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l4 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = C716::f716($l3, $l4, 1154484, 8);
$t24 = $t23;
if ($t24) { break 3; }
$t25 = C716::f716($l3, $l4, 1154492, 7);
$t26 = ($t25 === 0);
if ($t26) { break 4; }
break 3;
} while (false);
$t27 = $l3 + 12; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = C716::f716($l3, $l4, 1154484, 8);
$t31 = $t30;
if ($t31) { break 2; }
$t32 = C716::f716($l3, $l4, 1154492, 7);
$t33 = ($t32 === 0);
if ($t33) { break 3; }
break 2;
} while (false);
$t34 = $l3 + 12; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = C5963::f5963(unpack('V', $__astroCompiler_M, $t34)[1]);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = (int)(($l2 !== 0));
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
