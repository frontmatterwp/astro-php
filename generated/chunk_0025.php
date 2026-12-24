<?php
namespace AstroValidation;
function f944($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 7; $t1 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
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
do {
do {
do {
do {
do {
$l2 = $l0 & 255;
$t2 = ($l2 + 4294967182) & 0xFFFFFFFF;
if ($t2 === 0) { break 6; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 2; } elseif ($t2 === 4) { break 7; } elseif ($t2 === 5) { break 2; } elseif ($t2 === 6) { break 2; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } elseif ($t2 === 9) { break 2; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 10; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 11; } else { break 1; }
} while (false);
do {
$t3 = ($l2 + 4294967160) & 0xFFFFFFFF;
if ($t3 === 0) { break 12; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 14; } elseif ($t3 === 5) { break 2; } elseif ($t3 === 6) { break 15; } elseif ($t3 === 7) { break 2; } elseif ($t3 === 8) { break 2; } elseif ($t3 === 9) { break 16; } elseif ($t3 === 10) { break 17; } else { break 1; }
} while (false);
$l0 = 14;
$t4 = ($l2 + 4294967202) & 0xFFFFFFFF;
if ($t4 === 0) { break 17; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 1; } elseif ($t4 === 4) { break 3; } elseif ($t4 === 5) { break 1; } elseif ($t4 === 6) { break 1; } elseif ($t4 === 7) { break 1; } elseif ($t4 === 8) { break 1; } elseif ($t4 === 9) { break 4; } else { break 1; }
} while (false);
$t5 = $l1 + 12; $t6 = 23; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; $t8 = ($l1 + 7) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f2957(1049314, ($l1 + 8) & 0xFFFFFFFF, 1083664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 12;
break 15;
} while (false);
$l0 = 11;
break 14;
} while (false);
$l0 = 0;
break 13;
} while (false);
$l0 = 2;
break 12;
} while (false);
$l0 = 5;
break 11;
} while (false);
$l0 = 13;
break 10;
} while (false);
$l0 = 10;
break 9;
} while (false);
$l0 = 1;
break 8;
} while (false);
$l0 = 15;
break 7;
} while (false);
$l0 = 7;
break 6;
} while (false);
$l0 = 9;
break 5;
} while (false);
$l0 = 8;
break 4;
} while (false);
$l0 = 4;
break 3;
} while (false);
$l0 = 6;
break 2;
} while (false);
$l0 = 3;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f945($l0, $l1) {
$t0 = f447(1073897, 32);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f946($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
$l5 = $l1 & 255;
$t0 = ($l5 === 10);
if ($t0) { break 1; }
$t1 = ($l5 === 23);
if ($t1) { break 2; }
f889(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t2 = $l4 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = ord($__hbM[$t3]);
break 3;
} while (false);
$t4 = $l2 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 72; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 16; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4 + 64; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l4 + 56; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4 + 48; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
f1431(($l4 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l3);
do {
do {
$t16 = $l3 + 544; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l1 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l3 = unpack('V', $__hbM, $t17)[1];
$t18 = $l3 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = unpack('V', $__hbM, $t18)[1];
$t19 = ($l2 < 32);
if ($t19) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t20 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l2 < (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l3 + 16; $t23 = $l2; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = f2853($l1, 4, 32);
$l2 = $t24;
$t25 = ($l2 === 0);
if ($t25) { break 4; }
} while (false);
$t26 = $l4 + 40; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l2 + 24; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l4 + 32; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l2 + 16; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l4 + 24; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l2 + 8; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l4 + 16; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l2; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$l3 = 8;
break 2;
} while (false);
$t38 = $l2 + 24; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l4 + 72; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 16; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l4 + 64; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l2 + 8; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l4 + 56; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l2; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l4 + 48; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
f1432(($l4 + 16) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l3);
do {
do {
$t50 = $l3 + 544; if ($t50 + 4 > $__hbN) __oob($t50);
$l1 = unpack('V', $__hbM, $t50)[1];
$t51 = $l1 + 8; if ($t51 + 4 > $__hbN) __oob($t51);
$l3 = unpack('V', $__hbM, $t51)[1];
$t52 = $l3 + 16; if ($t52 + 4 > $__hbN) __oob($t52);
$l2 = unpack('V', $__hbM, $t52)[1];
$t53 = ($l2 < 32);
if ($t53) { break 1; }
$l2 = (($l2 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t54 = $l3; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = ($l2 < (unpack('V', $__hbM, $t54)[1]));
if ($t55) { break 1; }
$t56 = $l3 + 16; $t57 = $l2; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
break 2;
} while (false);
$t58 = f2853($l1, 4, 32);
$l2 = $t58;
$t59 = ($l2 === 0);
if ($t59) { break 3; }
} while (false);
$t60 = $l4 + 40; if ($t60 + 8 > $__hbN) __oob($t60);
$t61 = $l2 + 24; $t62 = unpack('P', $__hbM, $t60)[1]; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
$t63 = $l4 + 32; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l2 + 16; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$t66 = $l4 + 24; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l2 + 8; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l4 + 16; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l2; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$l3 = 9;
} while (false);
$t72 = $l0; $t73 = $l3; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
$t74 = $l0 + 4; $t75 = $l2; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f947($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = 255;
$l5 = 0;
do {
do {
do {
$t0 = f983($l1);
$t1 = $t0 & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
f984($l3, $l1, 1);
$l4 = 11;
$t2 = $l3 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
f986(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l4 = ord($__hbM[$t4]);
} while (false);
$t5 = $l0 + 4; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l4; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f948($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$l4 = 255;
$l5 = 0;
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 39);
if ($t1) { break 1; }
$t2 = f351($l1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
f337($l1);
f918(($l3 + 8) & 0xFFFFFFFF, $l1, 1);
do {
$t5 = $l3 + 8; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 7);
if ($t6) { break 1; }
do {
$t7 = $l3 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = f303(($l5 + 8) & 0xFFFFFFFF, 1069264);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l5 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f911(1069176, 5, unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t12);
} while (false);
f950($l3, $l1, $l6, $l5, 1, $l2);
$l4 = 11;
$t13 = $l3 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
break 2;
} while (false);
f243($l1);
} while (false);
$t14 = $l0 + 4; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l4; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f949($l0) {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967202) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 2567963155;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
$l1 = ($l1 + 4294967168) & 0xFFFFFFFF;
$t2 = ($l1 > 18);
if ($t2) { break 2; }
$t3 = ((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 416001) === 0);
if ($t3) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
}

function f950($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l3 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l9 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l6 + 16; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l6 + 8; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = f410($l9, $l8, $l7, ($l6 + 8) & 0xFFFFFFFF);
$l10 = $t9;
$t10 = $l3 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l8 = unpack('V', $__hbM, $t10)[1];
$t11 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$l11 = unpack('V', $__hbM, $t11)[1];
do {
do {
do {
$t12 = $l9 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l7 = unpack('V', $__hbM, $t12)[1];
$t13 = $l7 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l3 < 48);
if ($t14) { break 1; }
$l3 = (($l3 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t15 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l3 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l7 + 16; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l9, 4, 48);
$l3 = $t19;
$t20 = ($l3 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = $l3 + 40; $t22 = 280379760050175; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l3 + 32; $t24 = 0; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l3 + 28; $t26 = $l10; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 24; $t28 = 0; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l3 + 20; $t30 = $l9; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 16; $t32 = 0; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 8; $t34 = 4; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l3 + 4; $t36 = $l8; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3; $t38 = $l11; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
do {
do {
$t39 = $l9 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l10 = unpack('V', $__hbM, $t39)[1];
$t40 = $l10 + 16; if ($t40 + 4 > $__hbN) __oob($t40);
$l7 = unpack('V', $__hbM, $t40)[1];
$t41 = ($l7 < 36);
if ($t41) { break 1; }
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t42 = $l10; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = ($l7 < (unpack('V', $__hbM, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l10 + 16; $t45 = $l7; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l9, 4, 36);
$l7 = $t46;
$t47 = ($l7 === 0);
if ($t47) { break 2; }
} while (false);
$t48 = $l7 + 32; $t49 = 2; if ($t48 + 1 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255);
$t50 = $l7 + 24; $t51 = -4294967296; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l7 + 20; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l7 + 12; $t55 = 4294967297; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l7 + 8; $t57 = $l3; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l7 + 4; $t59 = $l8; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l7; $t61 = $l11; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
do {
$t62 = $l1 + 296; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = (((unpack('P', $__hbM, $t62)[1]) & 256) === 0);
if ($t63) { break 1; }
$t64 = $l1 + 288; if ($t64 + 8 > $__hbN) __oob($t64);
$l12 = unpack('P', $__hbM, $t64)[1];
$t65 = f975(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t65);
} while (false);
f283($l1, 148);
$t66 = $l6 + 24; $t67 = $l4; if ($t66 + 1 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255);
$t68 = $l6 + 8; $t69 = $l7; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l6 + 12; $t71 = 0; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l6 + 20; $t73 = $l2; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
f973($l6, $l1, ($l6 + 8) & 0xFFFFFFFF, $l5);
$t74 = $l6; if ($t74 + 1 > $__hbN) __oob($t74);
$l3 = ord($__hbM[$t74]);
$t75 = $l6 + 4; if ($t75 + 4 > $__hbN) __oob($t75);
$t76 = $l0 + 4; $t77 = unpack('V', $__hbM, $t75)[1]; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = $l3; if ($t78 + 1 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255);
$__hbG0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f951($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
do {
$t1 = $l1 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = (ord($__hbM[$t1])) & 2;
$t2 = $l4;
if ($t2) { break 1; }
f2788(($l2 + 8) & 0xFFFFFFFF, $l3, 5);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f1375(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$l5 = 0;
$l6 = 255;
do {
do {
$t6 = $l1 + 297; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (((ord($__hbM[$t6])) & 1) === 0);
if ($t7) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t8 = f334($l1, 143);
$l8 = $t8;
do {
do {
$t9 = $l1 + 296; if ($t9 + 1 > $__hbN) __oob($t9);
$l5 = ord($__hbM[$t9]);
$t10 = ((($l5 + 4294967165) & 0xFFFFFFFF) < 4);
if ($t10) { break 1; }
$t11 = ((($l5 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t11) { break 1; }
$t12 = $l5;
if ($t12) { break 2; }
} while (false);
$l7 = 0;
$l5 = 0;
$t13 = ($l8 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l1 + 553; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = $l1 + 553; $t16 = (ord($__hbM[$t14])) | 2; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
f316($l2, $l1);
$t17 = $l2 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l7 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2; if ($t18 + 1 > $__hbN) __oob($t18);
$l6 = ord($__hbM[$t18]);
$t19 = $l1 + 553; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = $l1 + 553; $t21 = ((ord($__hbM[$t19])) & 253) | $l4; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$l5 = $l8;
} while (false);
$t22 = $l1 + 548; if ($t22 + 4 > $__hbN) __oob($t22);
$l8 = unpack('V', $__hbM, $t22)[1];
do {
do {
$t23 = $l1 + 544; if ($t23 + 4 > $__hbN) __oob($t23);
$l9 = unpack('V', $__hbM, $t23)[1];
$t24 = $l9 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$l4 = unpack('V', $__hbM, $t24)[1];
$t25 = $l4 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
$t26 = ($l1 < 24);
if ($t26) { break 1; }
$l1 = (($l1 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t27 = $l4; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ($l1 < (unpack('V', $__hbM, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l4 + 16; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
break 2;
} while (false);
$t31 = f2853($l9, 4, 24);
$l1 = $t31;
$t32 = $l1;
if ($t32) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l1 + 20; $t34 = $l5; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l1 + 16; $t36 = 4294967295; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 12; $t38 = $l7; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 8; $t40 = $l6; if ($t39 + 1 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255);
$t41 = $l1 + 4; $t42 = $l8; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1; $t44 = $l3; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0 + 4; $t46 = $l1; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = 30; if ($t47 + 1 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f952($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
f953($l3, $l1, $l2);
f807($l1);
$t0 = $l1 + 548; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 4; $t2 = $l4; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = (($l2 & 255) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f954(unpack('V', $__hbM, $t4)[1], $l4);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = f382($l1, $l3);
$t7 = $l0 + 4; $t8 = $t6; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = 32; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f953($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
$t1 = f334($l1, 5);
$l4 = $t1;
f283($l1, 75);
$t2 = $l3 + 56; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 48; $t5 = 4; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l3 + 60; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l4 = ($l4) ? 4 : 3;
$l5 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = ($l3 + 20) & 0xFFFFFFFF;
$l2 = (int)((($l2 & 255) !== 6));
while (true) {
f955(($l3 + 12) & 0xFFFFFFFF, $l1, $l2, $l4);
do {
$t9 = $l3 + 20; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) === 0);
if ($t10) { break 1; }
f2577($l3, $l6);
$t11 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l3 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f956(unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
f306($l5, $t13);
} while (false);
f717(($l3 + 48) & 0xFFFFFFFF, ($l3 + 12) & 0xFFFFFFFF);
$t14 = f334($l1, 100);
$t15 = $t14;
if ($t15) { continue 1; }
break;
}
$t16 = $l0; $t17 = $l7; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 48; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 56; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0 + 16; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l0 + 29; $t25 = 0; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l0 + 28; $t27 = $l4; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l0 + 24; $t29 = 4294967295; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 548; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l0 + 4; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
}

function f954($l0, $l1) {
$t0 = f447(1081261, 63);
$t1 = f2633($t0, 1081324, 42);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f955($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
f961(($l4 + 16) & 0xFFFFFFFF, $l1);
$t1 = $l4 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 16; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
do {
do {
$t3 = $l1 + 552; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 1);
if ($t4) { break 1; }
$l8 = 0;
$l9 = 0;
break 2;
} while (false);
$t5 = $l1 + 288; if ($t5 + 8 > $__hbN) __oob($t5);
$l14 = unpack('P', $__hbM, $t5)[1];
$l9 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
$t6 = $l1 + 296; if ($t6 + 8 > $__hbN) __oob($t6);
$l15 = unpack('P', $__hbM, $t6)[1];
$l10 = ($l15 & 0xFFFFFFFF);
$l11 = ($l14 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
$t7 = $l7 & 255;
if ($t7) { break 1; }
$t8 = (($l15 & 256) !== 0);
if ($t8) { break 1; }
$l16 = __shru64($l14, 32);
do {
$l10 = ($l15 & 0xFFFFFFFF);
$t9 = (($l10 & 255) === 96);
if ($t9) { break 1; }
$l9 = ($l16 & 0xFFFFFFFF);
break 3;
} while (false);
$l12 = ($l16 & 0xFFFFFFFF);
f337($l1);
$t10 = $l1 + 288; if ($t10 + 8 > $__hbN) __oob($t10);
$l15 = unpack('P', $__hbM, $t10)[1];
$l9 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
$l13 = ($l14 & 0xFFFFFFFF);
$t11 = $l1 + 296; if ($t11 + 4 > $__hbN) __oob($t11);
$l10 = unpack('V', $__hbM, $t11)[1];
$l11 = ($l15 & 0xFFFFFFFF);
$l8 = 1;
break 2;
} while (false);
} while (false);
do {
$t12 = (($l10 & 255) !== 126);
if ($t12) { break 1; }
$t13 = f962($l11, $l9);
f306(($l1 + 320) & 0xFFFFFFFF, $t13);
f337($l1);
} while (false);
$t14 = f963($l1);
$l9 = $t14;
} while (false);
do {
do {
$t15 = f334($l1, 103);
$t16 = $t15;
if ($t16) { break 1; }
$l10 = 255;
break 2;
} while (false);
f316(($l4 + 8) & 0xFFFFFFFF, $l1);
$t17 = $l4 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l11 = unpack('V', $__hbM, $t17)[1];
$t18 = $l4 + 8; if ($t18 + 1 > $__hbN) __oob($t18);
$l10 = ord($__hbM[$t18]);
} while (false);
$t19 = $l4 + 61; $t20 = $l8; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l4 + 60; $t22 = $l3; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 52; $t26 = $l11; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 48; $t28 = $l10; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l4 + 44; $t30 = $l9; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 40; $t32 = $l6; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 36; $t34 = $l7; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l4 + 28; $t36 = $l5; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 548; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l4 + 32; $t39 = unpack('V', $__hbM, $t37)[1]; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = $l1 + 553; if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = (((ord($__hbM[$t40])) & 64) === 0);
if ($t41) { break 1; }
$t42 = (($l10 & 255) === 255);
if ($t42) { break 1; }
$t43 = f2563($l3);
$l10 = $t43;
do {
$t44 = $l9;
if ($t44) { break 1; }
$t45 = $l10;
if ($t45) { break 2; }
} while (false);
f2577($l4, ($l4 + 48) & 0xFFFFFFFF);
$t46 = $l4; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l4 + 4; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = f964(unpack('V', $__hbM, $t46)[1], unpack('V', $__hbM, $t47)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t48);
} while (false);
do {
$t49 = ($l2 === 0);
if ($t49) { break 1; }
f957($l1, ($l4 + 28) & 0xFFFFFFFF);
} while (false);
do {
$t50 = ($l8 === 0);
if ($t50) { break 1; }
do {
do {
$t51 = $l4 + 48; if ($t51 + 1 > $__hbN) __oob($t51);
$t52 = ((ord($__hbM[$t51])) !== 255);
if ($t52) { break 1; }
$t53 = $l4 + 44; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = unpack('V', $__hbM, $t53)[1];
if ($t54) { break 3; }
$t55 = f965($l13, $l12);
$l8 = $t55;
break 2;
} while (false);
$t56 = f966($l13, $l12);
$l8 = $t56;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l8);
} while (false);
__copy($__hbM, $l0, ($l4 + 28) & 0xFFFFFFFF, 36);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f956($l0, $l1) {
$t0 = f447(1081788, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f957($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1 + 20; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l0 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = (ord($__hbM[$t2])) & 64;
if ($t3) { break 1; }
$l3 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t4 = $l1 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 0);
if ($t5) { break 1; }
f2577(($l2 + 24) & 0xFFFFFFFF, $l3);
$t6 = $l2 + 24; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = f958(unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$l1 = $t8;
break 2;
} while (false);
do {
$t9 = $l1 + 32; if ($t9 + 1 > $__hbN) __oob($t9);
$l1 = ord($__hbM[$t9]);
$t10 = ($l1 === 2);
if ($t10) { break 1; }
$t11 = f2564($l1);
$t12 = ($t11 === 0);
if ($t12) { break 3; }
f2577(($l2 + 16) & 0xFFFFFFFF, $l3);
$t13 = $l2 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l2 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f959(unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
$l1 = $t15;
break 2;
} while (false);
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t16 = $l2 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l2 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = f960(unpack('V', $__hbM, $t16)[1], unpack('V', $__hbM, $t17)[1]);
$l1 = $t18;
} while (false);
f306(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f958($l0, $l1) {
$t0 = f447(1080292, 48);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1078292, 45);
return $t2;
}

function f959($l0, $l1) {
$t0 = f447(1081744, 44);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1078292, 45);
return $t2;
}

function f960($l0, $l1) {
$t0 = f447(1078252, 40);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1078292, 45);
return $t2;
}

function f961($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967188) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
f1104(($l2 + 8) & 0xFFFFFFFF, $l1);
$l1 = 0;
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
break 3;
} while (false);
f1105(($l2 + 16) & 0xFFFFFFFF, $l1);
$l1 = 2;
$t3 = $l2 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
f1106(($l2 + 24) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 24; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
} while (false);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f962($l0, $l1) {
$t0 = f447(1079805, 40);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079845, 14);
return $t2;
}

function f963($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 552; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = (((((unpack('P', $__hbM, $t2)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l3 = unpack('P', $__hbM, $t4)[1];
f337($l0);
f323(($l1 + 8) & 0xFFFFFFFF, $l0);
$t5 = $l0 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 8; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f756(unpack('V', $__hbM, $t5)[1], ($l3 & 0xFFFFFFFF), unpack('V', $__hbM, $t6)[1], ord($__hbM[$t7]), unpack('V', $__hbM, $t8)[1]);
$l2 = $t9;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f964($l0, $l1) {
$t0 = f509(1082391, 4, 1082395, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f965($l0, $l1) {
$t0 = f509(1082249, 4, 1082253, 81);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f966($l0, $l1) {
$t0 = f509(1078516, 4, 1078520, 79);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f967($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 56; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 48; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l5 + 60; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
while (true) {
f955(($l5 + 12) & 0xFFFFFFFF, $l0, $l3, $l2);
f717(($l5 + 48) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
$t7 = f334($l0, 100);
$t8 = $t7;
if ($t8) { continue 1; }
break;
}
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
f807($l0);
} while (false);
$t10 = $l0 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
do {
do {
do {
$t11 = $l0 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$t12 = $l7 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$l0 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l0 < 32);
if ($t14) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t15 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l0 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l3 + 16; $t18 = $l0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l7, 4, 32);
$l0 = $t19;
$t20 = ($l0 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 48; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l5 + 56; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0 + 16; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$t31 = $l0 + 29; $t32 = $l4; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$t33 = $l0 + 28; $t34 = $l2; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l0 + 24; $t36 = 4294967295; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f968($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$t1 = ($l0 !== 10);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
do {
$t2 = ($l0 === 35);
if ($t2) { break 1; }
$t3 = ($l0 === 82);
if ($t3) { break 2; }
f2953(1067337, 40, 1069216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 0;
return $s0;
} while (false);
return 1;
}

function f969($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f346(($l3 + 64) & 0xFFFFFFFF, $l1);
f337($l1);
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l5 = ord($__hbM[$t1]);
do {
do {
do {
do {
$t2 = $l2 & 255;
if ($t2) { break 1; }
$t3 = f970($l5);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
f348($l1, ($l3 + 64) & 0xFFFFFFFF);
do {
$t5 = f949($l5);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = f927($l5);
$t8 = ($t7 === 0);
if ($t8) { break 3; }
} while (false);
f316(($l3 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 16; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = $l3 + 20; if ($t10 + 4 > $__hbN) __oob($t10);
f971(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, ord($__hbM[$t9]), unpack('V', $__hbM, $t10)[1]);
$l1 = 6;
$t11 = $l3 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$l5 = unpack('V', $__hbM, $t11)[1];
break 3;
} while (false);
f972($l3, $l1, $l4, 1, 0);
$t12 = $l3 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
f376(($l3 + 64) & 0xFFFFFFFF);
$l1 = 32;
break 2;
} while (false);
do {
do {
do {
$l6 = (($l5 & 255) + 4294967195) & 0xFFFFFFFF;
$t13 = ($l6 > 28);
if ($t13) { break 1; }
$t14 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 268435969;
if ($t14) { break 2; }
} while (false);
do {
do {
$t15 = $l2 & 255;
if ($t15) { break 1; }
$t16 = (($l5 & 255) !== 134);
if ($t16) { break 2; }
break 4;
} while (false);
$t17 = (($l5 & 255) !== 108);
if ($t17) { break 3; }
} while (false);
f337($l1);
f972(($l3 + 40) & 0xFFFFFFFF, $l1, $l4, 1, $l2);
$l1 = 32;
$t18 = $l3 + 44; if ($t18 + 4 > $__hbN) __oob($t18);
$l5 = unpack('V', $__hbM, $t18)[1];
break 3;
} while (false);
f830(($l3 + 56) & 0xFFFFFFFF, $l1);
$t19 = $l3 + 56; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = $l3 + 60; if ($t20 + 4 > $__hbN) __oob($t20);
f971(($l3 + 48) & 0xFFFFFFFF, $l1, $l4, ord($__hbM[$t19]), unpack('V', $__hbM, $t20)[1]);
$l1 = 6;
$t21 = $l3 + 52; if ($t21 + 4 > $__hbN) __oob($t21);
$l5 = unpack('V', $__hbM, $t21)[1];
break 2;
} while (false);
f896(($l3 + 32) & 0xFFFFFFFF, $l1);
$t22 = $l3 + 36; if ($t22 + 4 > $__hbN) __oob($t22);
f971(($l3 + 24) & 0xFFFFFFFF, $l1, $l4, 7, unpack('V', $__hbM, $t22)[1]);
$l1 = 6;
$t23 = $l3 + 28; if ($t23 + 4 > $__hbN) __oob($t23);
$l5 = unpack('V', $__hbM, $t23)[1];
} while (false);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l1; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$__hbG0 = ($l3 + 144) & 0xFFFFFFFF;
}

function f970($l0) {
$l1 = 0;
do {
$l1 = $l0 & 255;
$t0 = ((($l1 + 4294967271) & 0xFFFFFFFF) >= 2);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = ((($l1 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t1) { break 1; }
$t2 = ($l1 === 4);
if ($t2) { break 1; }
$s0 = (int)((((($l0 + 4294967291) & 0xFFFFFFFF) & 255) < 87));
return $s0;
} while (false);
return 1;
}

function f971($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f807($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
f816(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1], $l2, unpack('V', $__hbM, $t1)[1], $l3, $l4);
$t2 = $l5 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l1 = ord($__hbM[$t2]);
$t3 = $l5 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 4; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f972($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$t0 = f967($l1, $l2, $l3, 1, 0);
$l3 = $t0;
do {
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f954(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t6);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = 32; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
}

function f973($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l14 = 0;
$l15 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l5 = ord($__hbM[$t0]);
$t1 = $l2 + 16; if ($t1 + 1 > $__hbN) __oob($t1);
$l6 = ord($__hbM[$t1]);
$l7 = ($l5 & 4294967289) | (($l6 << (2 & 31)) & 0xFFFFFFFF);
$t2 = $l1 + 553; $t3 = $l7; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l8 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l10 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l11 = unpack('V', $__hbM, $t7)[1];
do {
do {
do {
$t8 = $l1 + 296; if ($t8 + 1 > $__hbN) __oob($t8);
$l12 = ord($__hbM[$t8]);
$t9 = ($l12 !== 109);
if ($t9) { break 1; }
$t10 = f974($l1);
$l7 = $t10;
break 2;
} while (false);
$t11 = $l1 + 553; $t12 = $l7 & 125; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
f942(($l4 + 16) & 0xFFFFFFFF, $l1, $l3);
$t13 = $l4 + 16; if ($t13 + 1 > $__hbN) __oob($t13);
$l2 = ord($__hbM[$t13]);
$t14 = $l4 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
$t15 = $l1 + 553; $t16 = $l7; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l4 + 28; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 24; $t20 = $l2; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
f2577(($l4 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t21 = $l1 + 544; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l4 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$l13 = unpack('V', $__hbM, $t22)[1];
$t23 = $l4 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$l14 = unpack('V', $__hbM, $t23)[1];
f816($l4, unpack('V', $__hbM, $t21)[1], $l13, $l14, $l2, $l3);
$t24 = $l4 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l15 = unpack('V', $__hbM, $t24)[1];
$t25 = $l1 + 544; if ($t25 + 4 > $__hbN) __oob($t25);
$l7 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4 + 44; $t27 = $l7; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 40; $t29 = 0; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 32; $t31 = 4; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
do {
do {
$t32 = $l7 + 8; if ($t32 + 4 > $__hbN) __oob($t32);
$l3 = unpack('V', $__hbM, $t32)[1];
$t33 = $l3 + 16; if ($t33 + 4 > $__hbN) __oob($t33);
$l2 = unpack('V', $__hbM, $t33)[1];
$t34 = ($l2 < 8);
if ($t34) { break 1; }
$l2 = (($l2 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t35 = $l3; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = ($l2 < (unpack('V', $__hbM, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l3 + 16; $t38 = $l2; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$t39 = f2853($l7, 4, 8);
$l2 = $t39;
$t40 = ($l2 === 0);
if ($t40) { break 3; }
} while (false);
$t41 = $l2 + 4; $t42 = $l15; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2; $t44 = 6; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 60; $t46 = $l7; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 52; $t48 = 4294967297; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l4 + 48; $t50 = $l2; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = f813($l7, $l13, $l14, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l7 = $t51;
} while (false);
$t52 = $l1 + 553; if ($t52 + 1 > $__hbN) __oob($t52);
$t53 = $l1 + 553; $t54 = ((ord($__hbM[$t52])) & 249) | ($l5 & 6); if ($t53 + 1 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255);
$t55 = $l1 + 548; if ($t55 + 4 > $__hbN) __oob($t55);
$l5 = unpack('V', $__hbM, $t55)[1];
do {
do {
$t56 = $l1 + 544; if ($t56 + 4 > $__hbN) __oob($t56);
$l3 = unpack('V', $__hbM, $t56)[1];
$t57 = $l3 + 8; if ($t57 + 4 > $__hbN) __oob($t57);
$l2 = unpack('V', $__hbM, $t57)[1];
$t58 = $l2 + 16; if ($t58 + 4 > $__hbN) __oob($t58);
$l1 = unpack('V', $__hbM, $t58)[1];
$t59 = ($l1 < 36);
if ($t59) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t60 = $l2; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = ($l1 < (unpack('V', $__hbM, $t60)[1]));
if ($t61) { break 1; }
$t62 = $l2 + 16; $t63 = $l1; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
$t64 = f2853($l3, 4, 36);
$l1 = $t64;
$t65 = ($l1 === 0);
if ($t65) { break 2; }
} while (false);
$t66 = $l1 + 34; $t67 = 0; if ($t66 + 2 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255);
$t68 = $l1 + 33; $t69 = $l6; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$t70 = $l1 + 24; $t71 = 4294967295; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l1 + 20; $t73 = $l7; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 16; $t75 = $l9; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 12; $t77 = $l10; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 8; $t79 = $l11; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 4; $t81 = $l5; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1; $t83 = $l8; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 32; $t85 = (int)(($l12 !== 109)); if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l0 + 4; $t87 = $l1; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0; $t89 = 11; if ($t88 + 1 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f974($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 553; if ($t1 + 1 > $__hbN) __oob($t1);
$l2 = ord($__hbM[$t1]);
$t2 = $l0 + 553; $t3 = ($l2 & 119) | 8; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
f1150($l1, $l0);
$t4 = $l0 + 553; $t5 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$l2 = ($l3 & 0xFFFFFFFF);
f284($l0, 132, $l2, ((__shru64($l3, 32)) & 0xFFFFFFFF));
$t6 = $l0 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 548; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = f813(unpack('V', $__hbM, $t6)[1], $l2, unpack('V', $__hbM, $t7)[1], $l1, ($l1 + 16) & 0xFFFFFFFF);
$l0 = $t8;
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f975($l0, $l1) {
$t0 = f447(1078044, 42);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1078086, 33);
return $t2;
}

function f976($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
$t1 = f334($l1, 39);
$l3 = $t1;
$t2 = $l1 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = $l1 + 553; $t4 = (($l3) ? 4 : 0) | $l4; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f977(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 543; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = (((((ord($__hbM[$t7])) + 4294967291) & 0xFFFFFFFF) & 255) >= 2);
if ($t8) { break 1; }
$t9 = $l5 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ((unpack('V', $__hbM, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l2 + 12; if ($t11 + 1 > $__hbN) __oob($t11);
$l6 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = ord($__hbM[$t11]);
$t13 = f978($l6, 1069232);
$t14 = $t13 + 36; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ($t12 | ((int)(((ord($__hbM[$t14])) !== 255)))) & 1;
if ($t15) { break 1; }
$t16 = f978($l6, 1069248);
$l6 = $t16;
$t17 = $l6 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l6 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f979(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
f980(($l2 + 16) & 0xFFFFFFFF, $l1, 4, 2);
$t20 = $l2 + 44; if ($t20 + 4 > $__hbN) __oob($t20);
$l6 = unpack('V', $__hbM, $t20)[1];
do {
$t21 = $l2 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = (((unpack('V', $__hbM, $t21)[1]) & 1) === 0);
if ($t22) { break 1; }
$t23 = $l2 + 20; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l2 + 24; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = f981(unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$l7 = $l4 & 4;
$l4 = 0;
do {
$t26 = $l1 + 552; if ($t26 + 1 > $__hbN) __oob($t26);
$t27 = ((ord($__hbM[$t26])) !== 1);
if ($t27) { break 1; }
$t28 = f982($l1);
$l4 = $t28;
} while (false);
$t29 = $l1 + 553; if ($t29 + 1 > $__hbN) __oob($t29);
$t30 = $l1 + 553; $t31 = ((ord($__hbM[$t29])) & 251) | $l7; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
do {
$t32 = $l1 + 296; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = (((unpack('P', $__hbM, $t32)[1]) & 256) === 0);
if ($t33) { break 1; }
$t34 = $l1 + 288; if ($t34 + 8 > $__hbN) __oob($t34);
$l9 = unpack('P', $__hbM, $t34)[1];
$t35 = f975(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t35);
} while (false);
f283($l1, 148);
$t36 = $l0 + 16; $t37 = $l3; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l0 + 8; $t39 = $l4; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l5; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 12; $t45 = $l8; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f977($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 + 552; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
$l4 = 0;
$l3 = 0;
$t2 = $l1 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = (((((unpack('P', $__hbM, $t2)[1]) & 0xFFFFFFFF)) & 255) !== 107);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l10 = unpack('P', $__hbM, $t4)[1];
f283($l1, 107);
$l5 = ($l10 & 0xFFFFFFFF);
f324(($l2 + 8) & 0xFFFFFFFF, $l1, 130, 100, $l5, ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t5 = $l2 + 24; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 16; if ($t6 + 8 > $__hbN) __oob($t6);
$l10 = unpack('P', $__hbM, $t6)[1];
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
f283($l1, 130);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
do {
$t10 = $l6;
if ($t10) { break 1; }
$t11 = f1208($l5, $l8);
f306(($l1 + 320) & 0xFFFFFFFF, $t11);
} while (false);
do {
do {
$t12 = $l1 + 544; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
$t13 = $l9 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l1 = unpack('V', $__hbM, $t13)[1];
$t14 = $l1 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l3 < 28);
if ($t15) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t16 = $l1; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l3 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l1 + 16; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = f2853($l9, 4, 28);
$l3 = $t20;
$t21 = ($l3 === 0);
if ($t21) { break 3; }
} while (false);
$t22 = $l3 + 24; $t23 = 4294967295; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 16; $t25 = $l10; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l3 + 12; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 8; $t29 = $l7; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 4; $t31 = $l8; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3; $t33 = $l5; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l0 + 4; $t35 = $l4; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l0; $t37 = $l3; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f978($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1) { break 1; }
f2967(0, 0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f979($l0, $l1) {
$t0 = f509(1078846, 4, 1078850, 110);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

