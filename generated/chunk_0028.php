<?php
namespace AstroPHP\Internal\Generated;
function f866($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
f867(($l7 + 4) & 0xFFFFFFFF, $l1, 1);
$t0 = $l1 + 548; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l8 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$t2 = $l7 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l7 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f868(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t4);
} while (false);
do {
do {
do {
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l9 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l1 < 68);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l1 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l5 + 16; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l9, 4, 68);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = $l1 + 16; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 12; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 8; $t20 = $l3; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 4; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
__copy($__astroPHP_M, ($l1 + 20) & 0xFFFFFFFF, ($l7 + 4) & 0xFFFFFFFF, 44);
$t25 = $l1 + 64; $t26 = 4294967295; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = 26; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$__astroPHP_G0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f867($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) + 4294967134) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } else { break 1; }
} while (false);
f2957(1065648, 129, 1065712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l5 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l6 < 32);
if ($t6) { break 1; }
$l6 = (($l6 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t7 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l6 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l5 + 16; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l4, 4, 32);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 3; }
} while (false);
$t13 = $l3 + 72; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l6 + 24; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 64; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l6 + 16; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l3 + 56; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l6 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l3 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l6; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l5 = unpack('V', $__astroPHP_M, $t25)[1];
$l2 = 1;
$l7 = 4;
$l8 = 0;
$l9 = 0;
$l10 = 1;
break 4;
} while (false);
do {
do {
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l4 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l6 < 8);
if ($t29) { break 1; }
$l6 = (($l6 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t30 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l6 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
$t32 = $l4 + 16; $t33 = $l6; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
break 2;
} while (false);
$t34 = f2853($l5, 4, 8);
$l6 = $t34;
$t35 = ($l6 === 0);
if ($t35) { break 2; }
} while (false);
$t36 = $l3 + 28; $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 20; $t39 = 4294967296; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l3 + 16; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
do {
do {
$t42 = $l1 + 544; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l5 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l4 + 16; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l6 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = ($l6 < 64);
if ($t45) { break 1; }
$l6 = (($l6 + 4294967232) & 0xFFFFFFFF) & 4294967292;
$t46 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l6 < (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
$t48 = $l4 + 16; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = f2853($l5, 4, 64);
$l6 = $t50;
$t51 = ($l6 === 0);
if ($t51) { break 2; }
} while (false);
$t52 = $l3 + 44; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 36; $t55 = 8589934592; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l3 + 32; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t58 = $l1 + 553; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l6 = ord($__astroPHP_M[$t58]);
$t59 = $l1 + 553; $t60 = $l6 | 1; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
f830(($l3 + 8) & 0xFFFFFFFF, $l1);
$t61 = $l3 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l3 + 8; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$l5 = ord($__astroPHP_M[$t62]);
$t63 = $l1 + 553; $t64 = $l6; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
f286(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
f803($l1);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t65 = $l1 + 312; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = unpack('V', $__astroPHP_M, $t65)[1];
if ($t66) { break 3; }
do {
do {
do {
$t67 = $l1 + 296; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$t68 = ((ord($__astroPHP_M[$t67])) + 4294967132) & 0xFFFFFFFF;
if ($t68 === 0) { break 2; } elseif ($t68 === 1) { break 3; } else { break 1; }
} while (false);
f283($l1, 165);
break 5;
} while (false);
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t69 = $l1 + 553; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$l6 = ord($__astroPHP_M[$t69]);
$t70 = $l1 + 553; $t71 = $l6 | 1; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
f830($l3, $l1);
$t72 = $l3 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l3; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l5 = ord($__astroPHP_M[$t73]);
$t74 = $l1 + 553; $t75 = $l6; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
f286(($l3 + 16) & 0xFFFFFFFF, $l5, $l4);
f803($l1);
continue 2;
} while (false);
break;
}
f879(($l3 + 48) & 0xFFFFFFFF, $l1, $l2);
f716(($l3 + 32) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t76 = $l3 + 28; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l5 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l3 + 24; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l8 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = $l3 + 20; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l9 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l3 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l7 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l3 + 44; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l4 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l3 + 40; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l2 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l3 + 36; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l10 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l3 + 32; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l6 = unpack('V', $__astroPHP_M, $t83)[1];
} while (false);
$t84 = $l0 + 40; $t85 = 4294967295; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 36; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 32; $t89 = $l8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 28; $t91 = $l9; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 24; $t93 = $l7; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l0 + 20; $t95 = $l4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 16; $t97 = $l2; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l0 + 12; $t99 = $l10; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l0 + 8; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l11; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 548; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l0 + 4; $t106 = unpack('V', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f868($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076105, 66);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f869($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l1);
$t1 = $l1 + 544; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 548; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f819(unpack('V', $__astroPHP_M, $t1)[1], $l2, unpack('V', $__astroPHP_M, $t2)[1]);
$t4 = $l0 + 4; $t5 = $t3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = 27; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f870($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, 108);
$t1 = $l1 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = $l1 + 553; $t3 = $l3 | 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l4 = ($l7 & 0xFFFFFFFF);
f312(($l2 + 12) & 0xFFFFFFFF, $l1, 131, 100, $l4, ((__shru64($l7, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 553; $t5 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
do {
$t6 = $l2 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) !== 1);
if ($t7) { break 1; }
$t8 = $l2 + 32; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f871(($l2 + 36) & 0xFFFFFFFF, ($l1 + 268) & 0xFFFFFFFF, $l4, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
} while (false);
f283($l1, 131);
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l1 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l6 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l6 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l1 < 28);
if ($t14) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l1 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l3 + 16; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l6, 4, 28);
$l1 = $t19;
$t20 = $l1;
if ($t20) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l2 + 20; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 16; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 24; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 4; $t34 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0; $t36 = 10; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f871($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l6, ($l5 + 16) & 0xFFFFFFFF);
$l11 = $t2;
$t3 = $l5 + 20; $t4 = ($l5 + 16) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = 1;
f462($l1, 1, $l6);
$t5 = $l5 + 28; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 24; $t8 = ($l5 + 20) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l5 + 8) & 0xFFFFFFFF, $l1, $l11, ($l5 + 24) & 0xFFFFFFFF, 1064076);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l7 = ($l6 + $l8) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l9 = ord($__astroPHP_M[$t13]);
$l10 = (($l11 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l7; $t15 = $l10; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((($l6 + ((unpack('V', $__astroPHP_M, $t16)[1]) & (($l8 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l10; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 12; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 8; $t24 = ((unpack('V', $__astroPHP_M, $t22)[1]) - ($l9 & 1)) & 0xFFFFFFFF; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l7 = 0;
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$t25 = (($l1 + 4294967292) & 0xFFFFFFFF); $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = (($l1 + 4294967288) & 0xFFFFFFFF); $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967284) & 0xFFFFFFFF); $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$l1 = ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF;
$l6 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t31 = $l6; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l11 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = (($l1 + 4294967292) & 0xFFFFFFFF); $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l6; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l11; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
} while (false);
$t38 = $l0; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f872($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (ord($__astroPHP_M[$t0])) & 4;
if ($t1) { break 1; }
$t2 = f842($l1);
$t3 = $t2;
if ($t3) { break 2; }
f873(($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3 + 24; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l2 = ord($__astroPHP_M[$t5]);
break 3;
} while (false);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
f337($l1);
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f874(($l3 + 40) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t7)[1]);
$t8 = $l1 + 544; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 40; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l3 + 44; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f810(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t8)[1], $l2, unpack('V', $__astroPHP_M, $t9)[1], ord($__astroPHP_M[$t10]), unpack('V', $__astroPHP_M, $t11)[1]);
$l2 = 13;
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
break 2;
} while (false);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l6 = unpack('P', $__astroPHP_M, $t13)[1];
$l2 = ($l6 & 0xFFFFFFFF);
do {
do {
$t14 = $l1 + 553; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) < __s32(0));
if ($t15) { break 1; }
$t16 = f875($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t16);
break 2;
} while (false);
$t17 = $l1 + 536; $t18 = 1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = f875($l2, ((__shru64($l6, 32)) & 0xFFFFFFFF));
f729($l1, $t19);
} while (false);
f337($l1);
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 553; $t22 = (ord($__astroPHP_M[$t20])) | 4; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
f874(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t23)[1]);
$t24 = $l3 + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l3 + 16; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l5 = ord($__astroPHP_M[$t25]);
$t26 = $l1 + 553; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 553; $t28 = (ord($__astroPHP_M[$t26])) & 251; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 548; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
f810(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t29)[1], $l2, unpack('V', $__astroPHP_M, $t30)[1], $l5, $l4);
$l2 = 13;
$t31 = $l3 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
} while (false);
$t32 = $l0; $t33 = $l2; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f873($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t1 = ($l5 === 113);
if ($t1) { break 1; }
$t2 = ($l5 === 124);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l7 = unpack('P', $__astroPHP_M, $t3)[1];
do {
$t4 = (($l4 & 255) !== 107);
if ($t4) { break 1; }
$t5 = $l1 + 542; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) << (16 & 31)) & 0xFFFFFFFF;
if ($t6) { break 3; }
} while (false);
f835(($l3 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l3 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l4 = ord($__astroPHP_M[$t8]);
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l8 = unpack('P', $__astroPHP_M, $t9)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$l5 = $l6 & 255;
$t10 = ($l5 === 113);
if ($t10) { break 1; }
$t11 = ($l5 !== 124);
if ($t11) { break 4; }
} while (false);
$t12 = (($l8 & 256) !== 0);
if ($t12) { break 3; }
$t13 = f888($l6);
$l5 = $t13;
f337($l1);
f889(($l3 + 16) & 0xFFFFFFFF, $l4, $l2, $l1);
$l4 = 29;
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 16; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = $l3 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = f811(unpack('V', $__astroPHP_M, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t15)[1], $l5, 0, ord($__astroPHP_M[$t16]), unpack('V', $__astroPHP_M, $t17)[1]);
$l2 = $t18;
break 3;
} while (false);
$t19 = f888($l4);
$l5 = $t19;
f337($l1);
f874(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t20 = $l3 + 40; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = $l3 + 44; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
f889(($l3 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t20]), unpack('V', $__astroPHP_M, $t21)[1], $l1);
$l4 = 29;
$t22 = $l1 + 544; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l3 + 32; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = $l3 + 36; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = f811(unpack('V', $__astroPHP_M, $t22)[1], $l2, unpack('V', $__astroPHP_M, $t23)[1], $l5, 1, ord($__astroPHP_M[$t24]), unpack('V', $__astroPHP_M, $t25)[1]);
$l2 = $t26;
break 2;
} while (false);
f890(($l3 + 8) & 0xFFFFFFFF, $l1);
$t27 = $l3 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l2 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l3 + 8; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l4 = ord($__astroPHP_M[$t28]);
} while (false);
$t29 = $l0; $t30 = $l4; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 4; $t32 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f874($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = f844($l1);
$t1 = $t0;
if ($t1) { break 1; }
f884(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
break 2;
} while (false);
f873($l3, $l1, $l2);
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l2 = ord($__astroPHP_M[$t5]);
} while (false);
$t6 = $l0; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f875($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069118, 79);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1069197, 79);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f876($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = f877($l4);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = $l3 & 4;
do {
do {
do {
$t4 = $l3 & 2;
if ($t4) { break 1; }
$l6 = (int)((($l4 & 255) === 88));
$t5 = $l6;
if ($t5) { break 2; }
$t6 = $l5;
if ($t6) { break 2; }
$t7 = (($l4 & 255) === 5);
if ($t7) { break 4; }
break 3;
} while (false);
$t8 = (($l4 & 255) !== 5);
if ($t8) { break 2; }
$t9 = $l5;
if ($t9) { break 2; }
break 3;
} while (false);
$t10 = $l6;
if ($t10) { break 2; }
} while (false);
f253($l0, $l1);
break 2;
} while (false);
f836($l1, $l4, $l3);
f863(($l2 + 12) & 0xFFFFFFFF, $l1, 4);
$t11 = $l0 + 20; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 12; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l1 = ($l2 + 20) & 0xFFFFFFFF;
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f877($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t0) { break 1; }
$t1 = f892($l0);
$l1 = $t1 ^ 1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f878($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, 110);
f830(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
f284($l1, 133, ($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
$t3 = $l0 + 4; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f879($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l12 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l12 & 0xFFFFFFFF);
$l5 = (($l4 + 94) & 0xFFFFFFFF) & 255;
$t1 = ($l5 >= 4);
if ($t1) { break 1; }
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 308; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l13 = unpack('P', $__astroPHP_M, $t4)[1];
$l6 = ((($l13 & 0xFFFFFFFF)) + 1) & 0xFFFFFFFF;
$t5 = $l5 + 1087404; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l7 = ord($__astroPHP_M[$t5]);
f757(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], $l6, ((((__shru64($l13, 32)) & 0xFFFFFFFF)) - $l7) & 0xFFFFFFFF, 1065612);
$l8 = 0;
$t6 = $l3 + 36; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 32; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
do {
$t8 = (((int)((($l12 & 65536) === 0))) === 0);
if ($t8) { break 1; }
$l10 = $l5;
$l11 = $l9;
break 4;
} while (false);
f789(($l3 + 24) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l10 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l11 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l11 === 0);
if ($t11) { break 2; }
$t12 = f400($l9, $l5, 13);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l8 = unpack('V', $__astroPHP_M, $t14)[1];
f672(($l3 + 52) & 0xFFFFFFFF, $l9, $l5, 1064987, 2, 1065628, 1);
f2580(($l3 + 16) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
f673(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1], unpack('V', $__astroPHP_M, $t16)[1], 13, 1065628, 1);
f2580(($l3 + 8) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f880($l3, unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1], $l8);
$t19 = $l3 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l9 = unpack('V', $__astroPHP_M, $t20)[1];
f541(($l3 + 40) & 0xFFFFFFFF);
f541(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
f2953(1063889, 40, 1065632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l1 + 299; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l8 = (ord($__astroPHP_M[$t21])) & 1;
} while (false);
f337($l1);
$t22 = $l1 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = ((unpack('V', $__astroPHP_M, $t22)[1]) - $l7) & 0xFFFFFFFF;
do {
$t23 = $l2;
if ($t23) { break 1; }
$t24 = $l11;
if ($t24) { break 1; }
$t25 = f881($l6, $l7);
f306(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$t26 = $l0 + 29; $t27 = $l8; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 24; $t29 = 4294967295; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 20; $t31 = $l10; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0 + 16; $t33 = $l11; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 12; $t35 = $l5; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 8; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l1 = $l4 & 255;
$t42 = $l0 + 28; $t43 = ((int)(($l1 === 162))) | ((int)(($l1 === 165))); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f880($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 > $l5);
if ($t2) { break 1; }
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l3, 1, $l2);
$l5 = $t7;
$t8 = ($l5 === 0);
if ($t8) { break 2; }
} while (false);
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__astroPHP_M, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 4; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f881($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069585, 48);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f882($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = f883(((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF));
$l3 = $t2;
f337($l1);
$t3 = $l1 + 206; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f884($l2, $l1, unpack('V', $__astroPHP_M, $t4)[1]);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 12; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l6 = ord($__astroPHP_M[$t8]);
$t9 = $l2 + 8; $t10 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$l3 = $l3 & 255;
do {
$t11 = ($l4 === 0);
if ($t11) { break 1; }
f885(($l2 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l6 = ord($__astroPHP_M[$t13]);
} while (false);
$t14 = $l1 + 544; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f820(unpack('V', $__astroPHP_M, $t14)[1], ($l7 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t15)[1], $l3, $l6, $l5);
$t17 = $l0 + 4; $t18 = $t16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = 28; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f883($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 + 4294967262) & 0xFFFFFFFF;
if ($t2 === 0) { break 3; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 4; } else { break 1; }
} while (false);
do {
$t3 = ($l0 !== 14);
if ($t3) { break 1; }
$l0 = 6;
break 9;
} while (false);
$t4 = ($l0 === 96);
if ($t4) { break 4; }
$t5 = ($l0 === 112);
if ($t5) { break 5; }
$t6 = ($l0 === 123);
if ($t6) { break 6; }
$t7 = ($l0 === 147);
if ($t7) { break 7; }
} while (false);
$t8 = $l1 + 12; $t9 = 23; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 8; $t11 = ($l1 + 7) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
f2957(1049253, ($l1 + 8) & 0xFFFFFFFF, 1080152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 4;
break 6;
} while (false);
$l0 = 5;
break 5;
} while (false);
$l0 = 2;
break 4;
} while (false);
$l0 = 1;
break 3;
} while (false);
$l0 = 0;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f884($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = f845($l4);
$t2 = $t1;
if ($t2) { break 1; }
do {
do {
$l4 = $l4 & 255;
$t3 = ($l4 === 5);
if ($t3) { break 1; }
$t4 = ($l4 === 107);
if ($t4) { break 2; }
f873(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t5 = $l3 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
break 6;
} while (false);
f872(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l4 = ord($__astroPHP_M[$t8]);
break 5;
} while (false);
$t9 = $l1 + 542; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10) { break 2; }
$t11 = $l1 + 552; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 3; }
f374(($l3 + 64) & 0xFFFFFFFF, $l1);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l5 = unpack('P', $__astroPHP_M, $t13)[1];
f890(($l3 + 48) & 0xFFFFFFFF, $l1);
do {
$t14 = $l1 + 312; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 0);
if ($t15) { break 1; }
f348($l1, ($l3 + 64) & 0xFFFFFFFF);
f250(($l3 + 40) & 0xFFFFFFFF, $l1);
$t16 = $l3 + 44; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l3 + 40; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l4 = ord($__astroPHP_M[$t17]);
break 5;
} while (false);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f935(($l5 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t18)[1]);
f271(($l3 + 32) & 0xFFFFFFFF, $l1, $t19);
$t20 = $l3 + 36; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l1 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l4 = ord($__astroPHP_M[$t21]);
f376(($l3 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
f882($l3, $l1);
$l4 = 28;
$t22 = $l3 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
break 3;
} while (false);
f890(($l3 + 56) & 0xFFFFFFFF, $l1);
$t23 = $l3 + 60; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l3 + 56; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l4 = ord($__astroPHP_M[$t24]);
break 2;
} while (false);
f936(($l3 + 24) & 0xFFFFFFFF, $l1);
$l4 = 36;
$t25 = $l3 + 28; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
} while (false);
$t26 = $l0; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l0 + 4; $t29 = $l1; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f885($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t0 = f2556($l0);
$l0 = $t0;
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967282) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 6; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 6; } elseif ($t2 === 7) { break 1; } elseif ($t2 === 8) { break 4; } else { break 6; }
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l0 = ((unpack('V', $__astroPHP_M, $t3)[1]) + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (unpack('V', $__astroPHP_M, $t4)[1]) + 41; $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
return;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]) + 40; $t9 = 1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
break 2;
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l0 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 1; }
$t13 = $l0 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = (unpack('V', $__astroPHP_M, $t13)[1]) + 41; $t15 = 1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f886($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
$l7 = $l4 & 255;
$t0 = ((($l7 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t0) { break 1; }
do {
$t1 = ($l7 === 37);
if ($t1) { break 1; }
$t2 = ($l7 !== 15);
if ($t2) { break 3; }
$l4 = 16;
$t3 = $l1 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f756(unpack('V', $__astroPHP_M, $t3)[1], $l2, $l3, 0, $l5);
$l5 = $t4;
break 3;
} while (false);
$l4 = 16;
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f756(unpack('V', $__astroPHP_M, $t5)[1], $l2, $l3, 1, $l5);
$l5 = $t6;
break 2;
} while (false);
f887(($l6 + 8) & 0xFFFFFFFF, $l4, $l5);
$l4 = 16;
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l6 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = $l6 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = f756(unpack('V', $__astroPHP_M, $t7)[1], $l2, $l3, ord($__astroPHP_M[$t8]), unpack('V', $__astroPHP_M, $t9)[1]);
$l5 = $t10;
} while (false);
$t11 = $l0 + 4; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f887($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = (($l1 & 255) > 47);
if ($t0) { break 1; }
f2990(1065408, 43, ($l3 + 15) & 0xFFFFFFFF, 1065484, 1067388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f888($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$l2 = 1;
do {
do {
$l0 = $l0 & 255;
$t2 = ($l0 === 113);
if ($t2) { break 1; }
$t3 = ($l0 !== 124);
if ($t3) { break 2; }
$l2 = 0;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
$t4 = $l1 + 12; $t5 = 23; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 8; $t7 = ($l1 + 7) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f2957(1049443, ($l1 + 8) & 0xFFFFFFFF, 1080184);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

