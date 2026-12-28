<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11793 {
public static function f11793($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = (__indirect(unpack('V', $__astroCompiler_M, $t3)[1], 'I32,I32,I32->I32'))($l0, unpack('V', $__astroCompiler_M, $t2)[1], $l4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l2 = 1;
break 2;
} while (false);
do {
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
$l6 = ($l4 + (__mul32($l5, 12))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t9 = $l4; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = (ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8));
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } elseif ($t10 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t11 = $l4 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l2 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l2 < 65);
if ($t12) { break 1; }
$t13 = (($l1 + 12) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = unpack('V', $__astroCompiler_M, $t13)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t14 = (__indirect($l5, 'I32,I32,I32->I32'))($l0, 1258096, 64);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l2 = 1;
break 10;
} while (false);
$l2 = ($l2 + 4294967232) & 0xFFFFFFFF;
$t16 = ($l2 > 64);
if ($t16) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = ($l2 === 0);
if ($t17) { break 4; }
} while (false);
$t18 = (($l1 + 12) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (__indirect(unpack('V', $__astroCompiler_M, $t18)[1], 'I32,I32,I32->I32'))($l0, 1258096, $l2);
$t20 = ($t19 === 0);
if ($t20) { break 3; }
$l2 = 1;
break 6;
} while (false);
$t21 = $l4 + 4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = (($l1 + 12) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (__indirect(unpack('V', $__astroCompiler_M, $t23)[1], 'I32,I32,I32->I32'))($l0, unpack('V', $__astroCompiler_M, $t21)[1], unpack('V', $__astroCompiler_M, $t22)[1]);
$t25 = ($t24 === 0);
if ($t25) { break 2; }
$l2 = 1;
break 5;
} while (false);
$t26 = $l4 + 2; if ($t26 < 0 || $t26 + 2 > $__astroCompiler_N) __oob($t26);
$l2 = (ord($__astroCompiler_M[$t26]) | (ord($__astroCompiler_M[$t26 + 1]) << 8));
$t27 = $l3 + 12; $t28 = 0; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
$t29 = $l3 + 8; $t30 = 0; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
do {
$t31 = $l2;
if ($t31) { break 1; }
$l5 = 1;
break 2;
} while (false);
$l5 = (((((($l2 + 393206) & 0xFFFFFFFF) & (($l2 + 524188) & 0xFFFFFFFF)) ^ ((($l2 + 916504) & 0xFFFFFFFF) & (($l2 + 514288) & 0xFFFFFFFF))) >> (17 & 31)) + 1) & 0xFFFFFFFF;
} while (false);
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l8 = ((($l3 + 8) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
$l9 = __divu($l2, 10);
$t32 = $l8; $t33 = (($l2 - (__mul32($l9, 10))) & 0xFFFFFFFF) | 48; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
do {
$t34 = ($l7 === 0);
if ($t34) { break 1; }
$t35 = (($l8 + 4294967295) & 0xFFFFFFFF); $t36 = (__remu($l9, 10)) | 48; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255);
$t37 = ($l5 === 2);
if ($t37) { break 1; }
$t38 = (($l8 + 4294967294) & 0xFFFFFFFF); $t39 = (__remu((__divu($l2, 100)), 10)) | 48; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
$t40 = ($l5 === 3);
if ($t40) { break 1; }
$t41 = (($l8 + 4294967293) & 0xFFFFFFFF); $t42 = (__remu((__divu($l2, 1000)), 10)) | 48; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255);
$t43 = ($l5 === 4);
if ($t43) { break 1; }
$t44 = (($l8 + 4294967292) & 0xFFFFFFFF); $t45 = (__divu($l2, 10000)) | 48; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = ($l5 === 5);
if ($t46) { break 1; }
$t47 = (($l8 + 4294967291) & 0xFFFFFFFF); $t48 = 48; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255);
$t49 = ($l5 === 6);
if ($t49) { break 1; }
$t50 = (($l8 + 4294967290) & 0xFFFFFFFF); $t51 = 48; if ($t50 < 0 || $t50 + 1 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255);
$t52 = ($l5 === 7);
if ($t52) { break 1; }
$t53 = (($l8 + 4294967289) & 0xFFFFFFFF); $t54 = 48; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
} while (false);
$t55 = (($l1 + 12) & 0xFFFFFFFF); if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$t56 = (__indirect(unpack('V', $__astroCompiler_M, $t55)[1], 'I32,I32,I32->I32'))($l0, ($l3 + 8) & 0xFFFFFFFF, $l5);
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$l2 = 1;
break 4;
} while (false);
$l4 = ($l4 + 12) & 0xFFFFFFFF;
$t58 = ($l4 !== $l6);
if ($t58) { continue 1; }
break;
}
} while (false);
$l2 = 0;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
