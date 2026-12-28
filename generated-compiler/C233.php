<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C233 {
public static function f233($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l5 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = (((($l6 > 1)) ? (unpack('V', $__astroCompiler_M, $t2)[1]) : $l6) !== 1);
if ($t4) { break 3; }
$t5 = $l3;
if ($t5) { break 4; }
$t6 = C234::f234($l5, 0, 1080072);
$l3 = $t6;
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l6 === 0);
if ($t8) { break 2; }
do {
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l7 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l7; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l3 = ord($__astroCompiler_M[$t10]);
$t11 = (((($l3 + 4294967265) & 0xFFFFFFFF) & 255) < 4);
if ($t11) { break 1; }
$t12 = (((($l3 + 4294967261) & 0xFFFFFFFF) & 255) < 2);
if ($t12) { break 4; }
break 3;
} while (false);
$t13 = ($l6 === 1);
if ($t13) { break 2; }
$t14 = $l7 + 28; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (((((ord($__astroCompiler_M[$t14])) + 4294967261) & 0xFFFFFFFF) & 255) >= 2);
if ($t15) { break 2; }
break 3;
} while (false);
do {
$t16 = C9150::f9150(($l1 + 44) & 0xFFFFFFFF, 141, 1);
$t17 = $t16;
if ($t17) { break 1; }
C7486::f7486($l0, $l1, 38);
break 6;
} while (false);
C8874::f8874($l0, $l1, 1080124, 6);
break 5;
} while (false);
$t18 = C234::f234($l5, 0, 1080088);
$l6 = $t18;
$t19 = $l6 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t19)[1]), 28);
$t20 = $l6 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l6 = unpack('V', $__astroCompiler_M, $t20)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t21 = ($l3 === 0);
if ($t21) { break 3; }
$l3 = ($l3 + 4294967268) & 0xFFFFFFFF;
$t22 = $l6; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l7 = ord($__astroCompiler_M[$t22]);
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$t23 = ($l7 !== 30);
if ($t23) { continue 1; }
break;
}
} while (false);
C8874::f8874(($l4 + 16) & 0xFFFFFFFF, $l1, 1080120, 4);
$t24 = $l4 + 16; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l3 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = ($l3 === 4294967294);
if ($t25) { break 2; }
$t26 = $l4 + 44; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 28; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 36; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 20; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l4 + 28; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 12; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l4 + 20; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 4; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$t38 = $l0; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
break 3;
} while (false);
C235::f235($l4, $l5);
$t40 = $l4 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = ((unpack('V', $__astroCompiler_M, $t40)[1]) === 0);
if ($t41) { break 3; }
$t42 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = ($l3 === 0);
if ($t43) { break 3; }
$t44 = $l2 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C236::f236($l0, $l3, $l1, unpack('V', $__astroCompiler_M, $t44)[1], 0);
break 2;
} while (false);
C235::f235(($l4 + 8) & 0xFFFFFFFF, $l5);
$t45 = $l4 + 8; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l3 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l4 + 12; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l2 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
C237::f237(($l4 + 16) & 0xFFFFFFFF, $l3, ($l3 + (__mul32((unpack('V', $__astroCompiler_M, $t46)[1]), 20))) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t47)[1], 0);
do {
$t48 = $l4 + 16; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = ($l3 === 4294967294);
if ($t49) { break 1; }
$t50 = $l4 + 44; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l0 + 28; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l4 + 36; if ($t53 < 0 || $t53 + 8 > $__astroCompiler_N) __oob($t53);
$t54 = $l0 + 20; $t55 = unpack('P', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
__st64($__astroCompiler_M, $t54, $t55);
$t56 = $l4 + 28; if ($t56 < 0 || $t56 + 8 > $__astroCompiler_N) __oob($t56);
$t57 = $l0 + 12; $t58 = unpack('P', $__astroCompiler_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroCompiler_N) __oob($t57);
__st64($__astroCompiler_M, $t57, $t58);
$t59 = $l4 + 20; if ($t59 < 0 || $t59 + 8 > $__astroCompiler_N) __oob($t59);
$t60 = $l0 + 4; $t61 = unpack('P', $__astroCompiler_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroCompiler_N) __oob($t60);
__st64($__astroCompiler_M, $t60, $t61);
$t62 = $l0; $t63 = $l3; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
C7486::f7486($l0, $l1, 41);
} while (false);
$__astroCompiler_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1080104);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
